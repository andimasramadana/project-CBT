@extends('admin.layout')
@section('title', 'Pembayaran')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Operasional</p><h1 class="font-serif text-4xl">Pembayaran</h1></div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Reservasi</th><th class="py-3 pr-4">Tamu</th><th class="py-3 pr-4">Nominal</th><th class="py-3 pr-4">Metode</th><th class="py-3 pr-4">Status</th><th class="py-3">Verifikasi</th></tr></thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="border-b border-border/70 align-top">
                        <td class="py-3 pr-4">
                            <div>{{ $payment->reservation?->booking_code }}</div>
                            @if ($payment->gateway_order_id)
                                <div class="text-xs text-muted-foreground font-mono">{{ $payment->gateway_order_id }}</div>
                            @endif
                        </td>
                        <td class="py-3 pr-4">{{ $payment->reservation?->guest?->name }}</td>
                        <td class="py-3 pr-4">{{ Number::currency($payment->amount, 'IDR', 'id') }}</td>
                        <td class="py-3 pr-4">
                            <span class="uppercase">{{ $payment->method }}</span>
                            @if ($payment->isGatewayManaged())
                                <div class="text-[11px] text-primary font-semibold">Midtrans{{ $payment->payment_type ? ' · '.$payment->payment_type : '' }}</div>
                            @endif
                        </td>
                        <td class="py-3 pr-4">
                            <div>{{ ucfirst($payment->status) }}</div>
                            @if ($payment->gateway_status)
                                <div class="text-[11px] text-muted-foreground">{{ $payment->gateway_status }}</div>
                            @endif
                        </td>
                        <td class="py-3">
                            @if ($payment->isGatewayManaged())
                                <span class="text-xs text-muted-foreground">
                                    Otomatis via Midtrans
                                    @if ($payment->paid_at)
                                        · {{ $payment->paid_at->format('d M Y H:i') }}
                                    @endif
                                    @if ($payment->reference)
                                        · {{ $payment->reference }}
                                    @endif
                                </span>
                            @elseif ($payment->status === 'pending')
                                <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="flex flex-col gap-2 min-w-48">
                                    @csrf @method('PATCH')
                                    <input name="reference" value="{{ old('reference', $payment->reference) }}" placeholder="Referensi pembayaran" class="input">
                                    <div class="flex gap-2"><button name="status" value="paid" class="px-3 py-2 bg-primary text-primary-foreground text-xs">Tandai dibayar</button><button name="status" value="rejected" class="px-3 py-2 border border-border text-xs">Tolak</button></div>
                                </form>
                            @else
                                <span class="text-xs text-muted-foreground">{{ $payment->verified_at?->format('d M Y H:i') ?? '—' }} {{ $payment->reference }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="py-6 text-muted-foreground" colspan="6">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $payments->links() }}</div>
    </div>
@endsection
