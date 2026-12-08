@extends('layouts.app')

@section('title', 'Konfirmasi Reservasi — Wikrama Hotel Bogor')

@section('content')
    @php
        $payment = $reservation->payments->sortByDesc('id')->first();
        $isPaid = $payment?->isPaid() ?? false;
        $statusLabel = match ($payment?->status) {
            'paid' => 'Lunas',
            'expired' => 'Kedaluwarsa',
            'rejected' => 'Ditolak',
            'refunded' => 'Dikembalikan',
            default => 'Menunggu Pembayaran',
        };
        $statusUrl = $payment?->gateway_order_id
            ? route('payment.status', ['payment' => $payment, 'order_id' => $payment->gateway_order_id])
            : ($payment ? route('payment.status', $payment) : '');
    @endphp
    <section class="min-h-[65vh] flex items-center justify-center py-20 px-6 bg-secondary/40">
        <div class="max-w-md w-full bg-card border border-border rounded-sm p-8 text-center shadow-[var(--shadow-soft)] animate-in zoom-in" data-midtrans-container>
            <x-icon name="check" class="w-12 h-12 text-primary mx-auto mb-4" />
            <h1 class="font-serif text-2xl mb-2">{{ $isPaid ? 'Pembayaran Berhasil' : 'Pemesanan Diterima' }}</h1>
            <p class="text-sm text-muted-foreground mb-1">Kode Booking: <span class="text-foreground font-bold">{{ $reservation->booking_code }}</span></p>
            <p class="text-sm text-muted-foreground mb-4">
                Status reservasi: <span class="font-semibold text-foreground" data-reservation-status>{{ ucfirst($reservation->status) }}</span>
                · Pembayaran: <span class="font-semibold {{ $isPaid ? 'text-primary' : 'text-foreground' }}" data-payment-status>{{ $statusLabel }}</span>
            </p>

            @if (session('payment_notice'))
                <div class="mb-4 p-3 bg-primary/10 border border-primary/20 text-xs text-foreground rounded-sm" data-payment-feedback>{{ session('payment_notice') }}</div>
            @elseif (session('payment_error'))
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-xs text-red-800 rounded-sm" data-payment-feedback>{{ session('payment_error') }}</div>
            @else
                <div class="mb-4 p-3 bg-secondary/60 border border-border text-xs text-muted-foreground rounded-sm hidden" data-payment-feedback></div>
            @endif

            <div class="bg-background border rounded-sm p-6 mb-6 text-left text-sm space-y-2">
                <div class="flex justify-between"><span>Tamu</span><span>{{ $reservation->guest->name }}</span></div>
                <div class="flex justify-between"><span>Check-in</span><span>{{ $reservation->check_in->format('d M Y') }}</span></div>
                <div class="flex justify-between"><span>Check-out</span><span>{{ $reservation->check_out->format('d M Y') }}</span></div>
                <div class="flex justify-between"><span>Kamar</span><span>{{ $reservation->items->first()?->room_name }}</span></div>
                @if ($payment)
                    <div class="flex justify-between"><span>Metode</span><span class="uppercase">{{ $payment->payment_type ?: $payment->method }}</span></div>
                @endif
                <div class="flex justify-between font-bold border-t border-border pt-2"><span>Total</span><span>{{ Number::currency($payment?->amount ?? 0, 'IDR', 'id') }}</span></div>
            </div>

            @if ($payment && ! $isPaid && $midtransEnabled)
                <div class="space-y-3 mb-4">
                    <button
                        type="button"
                        data-midtrans-pay
                        data-snap-token="{{ $payment->snap_token }}"
                        data-token-url="{{ route('payment.snap-token', $payment) }}"
                        data-status-url="{{ $statusUrl }}"
                        data-auto-open="{{ session('open_snap') ? 'true' : 'false' }}"
                        class="w-full py-3 bg-primary text-primary-foreground rounded-sm text-sm font-bold hover:bg-primary/90 transition-colors cursor-pointer"
                    >
                        Bayar Sekarang via Midtrans
                    </button>
                    <button
                        type="button"
                        data-midtrans-check
                        data-status-url="{{ $statusUrl }}"
                        class="w-full py-2.5 border border-border bg-background text-foreground rounded-sm text-xs font-semibold hover:bg-secondary/60 transition-colors cursor-pointer"
                    >
                        Cek Status Pembayaran
                    </button>
                </div>
            @elseif (! $isPaid)
                <p class="text-xs text-muted-foreground mb-6">Pembayaran belum dikonfirmasi. Tim hotel akan menghubungi Anda untuk langkah berikutnya.</p>
            @else
                <p class="text-xs text-primary font-medium mb-6">Pembayaran telah diterima dan reservasi Anda sudah dikonfirmasi.</p>
            @endif

            <a href="{{ route('home') }}" class="block w-full py-3 border border-border bg-background text-foreground rounded-sm text-sm hover:bg-secondary/60 transition-colors">Kembali ke Beranda</a>
        </div>
    </section>
@endsection

@if ($midtransEnabled && $midtransClientKey && $payment && ! $isPaid)
    @push('scripts')
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endpush
@endif
