<?php

namespace App\Services;

use App\Models\CafeOrder;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    /**
     * Status pembayaran internal yang dipakai pada model Payment/CafeOrder.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_REFUNDED = 'refunded';

    /**
     * Peta metode internal ke channel Midtrans Snap.
     */
    public const CHANNELS = [
        'bri' => ['code' => 'bri_va', 'label' => 'Bank BRI'],
        'bca' => ['code' => 'bca_va', 'label' => 'Bank BCA'],
        'mandiri' => ['code' => 'echannel', 'label' => 'Bank Mandiri'],
        'bni' => ['code' => 'bni_va', 'label' => 'Bank BNI'],
        'gopay' => ['code' => 'gopay', 'label' => 'GoPay'],
        'dana' => ['code' => 'dana', 'label' => 'DANA'],
        'ovo' => ['code' => 'ovo', 'label' => 'OVO'],
        'shopeepay' => ['code' => 'shopeepay', 'label' => 'ShopeePay'],
        'card' => ['code' => 'credit_card', 'label' => 'Kartu Kredit'],
        'visa' => ['code' => 'credit_card', 'label' => 'Visa'],
        'mastercard' => ['code' => 'credit_card', 'label' => 'Mastercard'],
    ];

    /**
     * Peta status transaksi Midtrans ke status pembayaran internal.
     */
    public const STATUS_MAP = [
        'settlement' => self::STATUS_PAID,
        'capture' => self::STATUS_PAID,
        'pending' => self::STATUS_PENDING,
        'authorize' => self::STATUS_PENDING,
        'deny' => self::STATUS_REJECTED,
        'cancel' => self::STATUS_REJECTED,
        'failure' => self::STATUS_REJECTED,
        'expire' => self::STATUS_EXPIRED,
        'refund' => self::STATUS_REFUNDED,
        'partial_refund' => self::STATUS_REFUNDED,
    ];

    public function enabled(): bool
    {
        return filled($this->serverKey());
    }

    public function isProduction(): bool
    {
        $configured = config('services.midtrans.is_production');

        if ($configured !== null && $configured !== '') {
            return filter_var($configured, FILTER_VALIDATE_BOOLEAN);
        }

        // Server key sandbox Midtrans selalu diawali "SB-".
        return ! str_starts_with((string) $this->serverKey(), 'SB-');
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function snapJsUrl(): string
    {
        return $this->snapBaseUrl().'/snap/snap.js';
    }

    /**
     * Membuat transaksi Snap untuk pembayaran reservasi.
     *
     * @return array{token: string, redirect_url: string, order_id: string}
     */
    public function createSnapForPayment(Payment $payment): array
    {
        $reservation = $payment->reservation;

        if (! $reservation) {
            throw new RuntimeException('Pembayaran tidak terhubung dengan reservasi.');
        }

        $orderId = $payment->gateway_order_id ?: $this->orderIdForReservation($payment);

        $items = $this->itemDetailsForReservation($reservation);
        $grossAmount = (int) round((float) $payment->amount);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => $this->customerDetailsForReservation($reservation),
            'item_details' => $this->reconcileItems($items, $grossAmount),
            'expiry' => [
                'unit' => 'minutes',
                'duration' => 1440,
            ],
        ];

        if (($channel = $this->channelCode($payment->method)) !== null) {
            $payload['enabled_payments'] = [$channel];
        }

        $result = $this->createSnapTransaction($payload, $orderId);

        $payment->update([
            'gateway' => 'midtrans',
            'gateway_order_id' => $result['order_id'],
            'snap_token' => $result['token'],
        ]);

        return $result;
    }

    /**
     * Membuat transaksi Snap untuk pesanan kafe.
     *
     * @return array{token: string, redirect_url: string, order_id: string}
     */
    public function createSnapForCafeOrder(CafeOrder $order): array
    {
        $orderId = $order->gateway_order_id ?: $this->orderIdForCafeOrder($order);

        $items = $this->itemDetailsForCafeOrder($order);
        $grossAmount = (int) round((float) $order->total_amount);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => Str::limit((string) $order->guest_name, 40, ''),
                'email' => 'tamu@wikramahotel.test',
                'phone' => '081200000000',
            ],
            'item_details' => $this->reconcileItems($items, $grossAmount),
            'expiry' => [
                'unit' => 'minutes',
                'duration' => 1440,
            ],
        ];

        if (($channel = $this->channelCode($order->payment_method)) !== null) {
            $payload['enabled_payments'] = [$channel];
        }

        $result = $this->createSnapTransaction($payload, $orderId);

        $order->update([
            'gateway' => 'midtrans',
            'gateway_order_id' => $result['order_id'],
            'snap_token' => $result['token'],
        ]);

        return $result;
    }

    /**
     * Mengambil status transaksi terbaru dari Midtrans.
     */
    public function fetchStatus(string $orderId): array
    {
        $response = $this->client()->get($this->apiBaseUrl().'/v2/'.urlencode($orderId).'/status');

        if ($response->failed()) {
            Log::error('Midtrans status check failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            throw new RuntimeException('Gagal mengambil status pembayaran dari Midtrans.');
        }

        return $response->json() ?? [];
    }

    /**
     * Memverifikasi signature notifikasi Midtrans.
     *
     * Format resmi: sha512(order_id + status_code + gross_amount + server_key).
     * Midtrans mengirim field signature sebagai `signature_key`.
     */
    public function verifyNotificationSignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = $payload['gross_amount'] ?? '';
        $signature = (string) ($payload['signature_key'] ?? $payload['signature'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signature === '') {
            return false;
        }

        // gross_amount bisa terkirim sebagai string ("16700.00") maupun angka.
        $amounts = array_values(array_unique(array_filter([
            is_string($grossAmount) ? $grossAmount : null,
            number_format((float) $grossAmount, 2, '.', ''),
            (string) (int) ((float) $grossAmount),
            (string) $grossAmount,
        ], fn ($value) => $value !== null && $value !== '')));

        foreach ($amounts as $amount) {
            $expected = hash('sha512', $orderId.$statusCode.$amount.$this->serverKey());

            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Menerjemahkan status transaksi Midtrans ke status pembayaran internal.
     */
    public function mapStatus(?string $transactionStatus): string
    {
        return self::STATUS_MAP[$transactionStatus ?? ''] ?? self::STATUS_PENDING;
    }

    public function orderIdForReservation(Payment $payment): string
    {
        if ($payment->reservation) {
            return (string) $payment->reservation->booking_code;
        }

        return 'WKR-PAY-'.$payment->getKey();
    }

    public function orderIdForCafeOrder(CafeOrder $order): string
    {
        return 'CAFE-'.$order->getKey().'-'.Str::upper(Str::random(6));
    }

    /**
     * @return array{token: string, redirect_url: string, order_id: string}
     */
    public function createSnapTransaction(array $payload, string $baseOrderId): array
    {
        $orderId = $baseOrderId;
        $attempt = 0;
        $maxAttempts = 3;

        while ($attempt < $maxAttempts) {
            $payload['transaction_details']['order_id'] = $orderId;
            $payload['callbacks']['finish'] = route('payment.finish', ['order_id' => $orderId]);

            $response = $this->client()
                ->post($this->snapBaseUrl().'/snap/v1/transactions', $payload);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'token' => (string) ($data['token'] ?? ''),
                    'redirect_url' => (string) ($data['redirect_url'] ?? ''),
                    'order_id' => $orderId,
                ];
            }

            $message = $this->errorMessage($response);

            // Order ID sudah pernah dipakai, coba lagi dengan suffix acak.
            if ($response->status() === 409 && Str::contains(Str::lower($message), 'order_id')) {
                $orderId = $baseOrderId.'-'.Str::upper(Str::random(4));
                $attempt++;

                continue;
            }

            // Channel tidak tersedia pada akun merchant: buka semua channel.
            if (
                $response->status() === 400
                && isset($payload['enabled_payments'])
                && Str::contains(Str::lower($message), 'payment')
            ) {
                Log::warning('Midtrans rejected payment channel, falling back to all channels', [
                    'order_id' => $orderId,
                    'error' => $message,
                ]);

                unset($payload['enabled_payments']);
                $attempt++;

                continue;
            }

            Log::error('Midtrans create transaction failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            throw new RuntimeException($message !== '' ? $message : 'Permintaan ke Midtrans gagal diproses.');
        }

        throw new RuntimeException('Gagal membuat transaksi pembayaran. Silakan coba lagi.');
    }

    private function errorMessage($response): string
    {
        $messages = $response->json('error_messages') ?? [];

        if (is_array($messages)) {
            $messages = array_values(array_filter($messages, 'is_string'));
            $message = implode(' ', $messages);
        } else {
            $message = (string) $messages;
        }

        return trim($message !== '' ? $message : (string) $response->body());
    }

    /**
     * Memastikan total item_details sama persis dengan gross_amount.
     *
     * @param  array<int, array{id: string, price: int, quantity: int, name: string}>  $items
     * @return array<int, array{id: string, price: int, quantity: int, name: string}>
     */
    private function reconcileItems(array $items, int $grossAmount): array
    {
        if ($items === []) {
            return [[
                'id' => 'ITEM-1',
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => 'Pembayaran',
            ]];
        }

        $total = array_sum(array_map(
            fn (array $item): int => (int) $item['price'] * (int) $item['quantity'],
            $items
        ));

        $difference = $grossAmount - $total;

        if ($difference !== 0) {
            $lastIndex = array_key_last($items);
            $items[$lastIndex]['price'] = max(1, (int) $items[$lastIndex]['price'] + $difference);
        }

        return $items;
    }

    private function channelCode(?string $method): ?string
    {
        return self::CHANNELS[$method]['code'] ?? null;
    }

    private function customerDetailsForReservation(Reservation $reservation): array
    {
        return [
            'first_name' => Str::limit((string) ($reservation->guest?->name ?? 'Tamu'), 40, ''),
            'email' => $reservation->guest?->email ?? 'tamu@wikramahotel.test',
            'phone' => $reservation->guest?->phone ?? '081200000000',
        ];
    }

    /**
     * @return array<int, array{id: string, price: int, quantity: int, name: string}>
     */
    private function itemDetailsForReservation(Reservation $reservation): array
    {
        $items = [];

        foreach ($reservation->items as $item) {
            $items[] = [
                'id' => 'RES-'.$item->id,
                'price' => (int) round((float) $item->price_per_night),
                'quantity' => max(1, (int) $item->nights),
                'name' => Str::limit((string) $item->room_name, 40, ''),
            ];
        }

        if ($items === []) {
            $items[] = [
                'id' => 'RES-'.$reservation->getKey(),
                'price' => (int) round((float) ($reservation->payments()->first()?->amount ?? 0)),
                'quantity' => 1,
                'name' => 'Reservasi Kamar',
            ];
        }

        return $items;
    }

    /**
     * @return array<int, array{id: string, price: int, quantity: int, name: string}>
     */
    private function itemDetailsForCafeOrder(CafeOrder $order): array
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id' => 'CAFE-'.$item->id,
                'price' => (int) round((float) $item->unit_price),
                'quantity' => max(1, (int) $item->quantity),
                'name' => Str::limit((string) $item->item_name, 40, ''),
            ];
        }

        if ($items === []) {
            $items[] = [
                'id' => 'CAFE-'.$order->getKey(),
                'price' => (int) round((float) $order->total_amount),
                'quantity' => 1,
                'name' => 'Pesanan Kafe',
            ];
        }

        return $items;
    }

    private function client(): PendingRequest
    {
        return Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->asJson()
            ->timeout(30);
    }

    private function serverKey(): string
    {
        return (string) config('services.midtrans.server_key');
    }
}
