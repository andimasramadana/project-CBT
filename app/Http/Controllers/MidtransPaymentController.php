<?php

namespace App\Http\Controllers;

use App\Models\CafeOrder;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransPaymentController extends Controller
{
    /**
     * Webhook notifikasi server-to-server dari Midtrans.
     */
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifyNotificationSignature($payload)) {
            Log::warning('Midtrans invalid webhook signature', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $target = $this->findTargetByOrderId($orderId);

        if (! $target) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $this->applyGatewayPayload($target, $payload, $midtrans);

        return response()->json(['message' => 'OK']);
    }

    /**
     * Callback redirect setelah tamu menyelesaikan pembayaran di Snap.
     */
    public function finish(Request $request, MidtransService $midtrans): RedirectResponse
    {
        $orderId = (string) $request->query('order_id', '');

        if ($orderId === '') {
            return redirect()->route('home');
        }

        $target = $this->findTargetByOrderId($orderId);

        if (! $target) {
            return redirect()->route('home');
        }

        if ($midtrans->enabled()) {
            try {
                $statusPayload = $midtrans->fetchStatus($orderId);
                $this->applyGatewayPayload($target, $statusPayload, $midtrans);
            } catch (Throwable $exception) {
                Log::warning('Midtrans finish status sync failed', [
                    'order_id' => $orderId,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        if ($target instanceof Payment && $target->reservation) {
            return redirect()
                ->route('booking.confirmation', $target->reservation)
                ->with('payment_notice', $target->status === MidtransService::STATUS_PAID
                    ? 'Pembayaran berhasil dikonfirmasi oleh Midtrans.'
                    : 'Status pembayaran sedang diperbarui.');
        }

        if ($target instanceof CafeOrder) {
            return redirect()
                ->route('cafe.index')
                ->with('order_reference', $target->getKey());
        }

        return redirect()->route('home');
    }

    /**
     * Membuat atau mengembalikan Snap token untuk pembayaran reservasi.
     */
    public function snapTokenForReservation(Payment $payment, MidtransService $midtrans): JsonResponse
    {
        if (! $midtrans->enabled()) {
            return response()->json(['message' => 'Midtrans belum dikonfigurasi.'], 503);
        }

        if ($payment->isPaid()) {
            return response()->json(['message' => 'Pembayaran sudah lunas.'], 422);
        }

        try {
            $result = $midtrans->createSnapForPayment($payment);

            return response()->json([
                'token' => $result['token'],
                'redirect_url' => $result['redirect_url'],
                'order_id' => $result['order_id'],
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * Sinkronisasi status pembayaran reservasi dari Midtrans API.
     */
    public function status(Request $request, Payment $payment, MidtransService $midtrans): JsonResponse
    {
        if (! $this->matchesOrderId($request, $payment->gateway_order_id)) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $orderId = $payment->gateway_order_id;

        if ($orderId && $midtrans->enabled() && ! $payment->isPaid()) {
            try {
                $payload = $midtrans->fetchStatus($orderId);
                $this->applyGatewayPayload($payment, $payload, $midtrans);
                $payment->refresh();
            } catch (Throwable $exception) {
                Log::info('Midtrans manual status check skipped', [
                    'payment_id' => $payment->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'status' => $payment->status,
            'gateway_status' => $payment->gateway_status,
            'payment_type' => $payment->payment_type,
            'paid_at' => $payment->paid_at?->toIso8601String(),
            'reservation_status' => $payment->reservation?->status,
        ]);
    }

    /**
     * Membuat atau mengembalikan Snap token untuk pesanan kafe.
     */
    public function snapTokenForCafeOrder(CafeOrder $cafeOrder, MidtransService $midtrans): JsonResponse
    {
        if (! $midtrans->enabled()) {
            return response()->json(['message' => 'Midtrans belum dikonfigurasi.'], 503);
        }

        if ($cafeOrder->isPaid()) {
            return response()->json(['message' => 'Pesanan kafe sudah lunas.'], 422);
        }

        try {
            $result = $midtrans->createSnapForCafeOrder($cafeOrder);

            return response()->json([
                'token' => $result['token'],
                'redirect_url' => $result['redirect_url'],
                'order_id' => $result['order_id'],
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * Sinkronisasi status pembayaran pesanan kafe dari Midtrans API.
     */
    public function cafeOrderStatus(Request $request, CafeOrder $cafeOrder, MidtransService $midtrans): JsonResponse
    {
        if (! $this->matchesOrderId($request, $cafeOrder->gateway_order_id)) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $orderId = $cafeOrder->gateway_order_id;

        if ($orderId && $midtrans->enabled() && ! $cafeOrder->isPaid()) {
            try {
                $payload = $midtrans->fetchStatus($orderId);
                $this->applyGatewayPayload($cafeOrder, $payload, $midtrans);
                $cafeOrder->refresh();
            } catch (Throwable $exception) {
                Log::info('Midtrans cafe order status check skipped', [
                    'cafe_order_id' => $cafeOrder->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'payment_status' => $cafeOrder->payment_status,
            'gateway_status' => $cafeOrder->gateway_status,
            'payment_type' => $cafeOrder->payment_type,
            'paid_at' => $cafeOrder->paid_at?->toIso8601String(),
        ]);
    }

    private function findTargetByOrderId(string $orderId): Payment|CafeOrder|null
    {
        $payment = Payment::query()->where('gateway_order_id', $orderId)->first();

        if ($payment) {
            return $payment;
        }

        $reservation = Reservation::query()->where('booking_code', $orderId)->first();

        if ($reservation) {
            return $reservation->payments()->latest('id')->first();
        }

        return CafeOrder::query()->where('gateway_order_id', $orderId)->first();
    }

    /**
     * Endpoint status hanya boleh diakses bila pemanggil mengetahui kode order.
     */
    private function matchesOrderId(Request $request, ?string $gatewayOrderId): bool
    {
        if (! $gatewayOrderId) {
            return false;
        }

        $provided = (string) $request->query('order_id', '');

        return $provided !== '' && hash_equals((string) $gatewayOrderId, $provided);
    }

    private function applyGatewayPayload(Payment|CafeOrder $target, array $payload, MidtransService $midtrans): void
    {
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        $mappedStatus = $midtrans->mapStatus($transactionStatus);

        if ($transactionStatus === 'capture') {
            $mappedStatus = match ($fraudStatus) {
                'challenge' => MidtransService::STATUS_PENDING,
                'deny' => MidtransService::STATUS_REJECTED,
                default => MidtransService::STATUS_PAID,
            };
        }

        if ($target->isPaid() && in_array($mappedStatus, [MidtransService::STATUS_PENDING, MidtransService::STATUS_EXPIRED], true)) {
            return;
        }

        $expiryTime = isset($payload['expiry_time'])
            ? Carbon::parse((string) $payload['expiry_time'])
            : null;
        $settlementTime = isset($payload['settlement_time'])
            ? Carbon::parse((string) $payload['settlement_time'])
            : now();

        DB::transaction(function () use ($target, $payload, $mappedStatus, $transactionStatus, $expiryTime, $settlementTime): void {
            if ($target instanceof Payment) {
                $updates = [
                    'gateway' => 'midtrans',
                    'gateway_transaction_id' => $payload['transaction_id'] ?? $target->gateway_transaction_id,
                    'gateway_order_id' => $payload['order_id'] ?? $target->gateway_order_id,
                    'gateway_status' => $transactionStatus !== '' ? $transactionStatus : $target->gateway_status,
                    'payment_type' => $payload['payment_type'] ?? $target->payment_type,
                    'expiry_date' => $expiryTime ?? $target->expiry_date,
                    'gateway_payload' => $payload,
                    'status' => $mappedStatus,
                ];

                if ($mappedStatus === MidtransService::STATUS_PAID) {
                    $updates['paid_at'] = $target->paid_at ?? $settlementTime;
                    $updates['verified_at'] = $target->verified_at ?? now();
                    $updates['reference'] = $payload['transaction_id'] ?? $payload['order_id'] ?? $target->reference;
                }

                $target->update($updates);

                if (
                    $mappedStatus === MidtransService::STATUS_PAID
                    && $target->reservation
                    && $target->reservation->status === 'pending'
                ) {
                    $target->reservation->update(['status' => 'confirmed']);
                }

                return;
            }

            $updates = [
                'gateway' => 'midtrans',
                'gateway_transaction_id' => $payload['transaction_id'] ?? $target->gateway_transaction_id,
                'gateway_order_id' => $payload['order_id'] ?? $target->gateway_order_id,
                'gateway_status' => $transactionStatus !== '' ? $transactionStatus : $target->gateway_status,
                'payment_type' => $payload['payment_type'] ?? $target->payment_type,
                'expiry_date' => $expiryTime ?? $target->expiry_date,
                'gateway_payload' => $payload,
                'payment_status' => $mappedStatus,
            ];

            if ($mappedStatus === MidtransService::STATUS_PAID) {
                $updates['paid_at'] = $target->paid_at ?? $settlementTime;
            }

            $target->update($updates);
        });
    }
}
