@extends('admin.layout')
@section('title', 'Pesanan Kafe')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Operasional</p><h1 class="font-serif text-4xl">Pesanan Kafe</h1></div>
    <div class="space-y-4">
        @forelse ($orders as $order)
            <article class="bg-card border border-border p-5">
                <div class="flex flex-wrap justify-between gap-3"><h2 class="font-semibold">Pesanan #{{ $order->id }} · {{ $order->guest_name }} (Kamar {{ $order->room_number }})</h2><span class="text-sm">{{ ucfirst($order->status) }} / pembayaran {{ ucfirst($order->payment_status) }}</span></div>
                <ul class="text-sm text-muted-foreground my-3">@foreach ($order->items as $item)<li>{{ $item->quantity }} × {{ $item->item_name }} — {{ Number::currency($item->subtotal, 'IDR', 'id') }}</li>@endforeach</ul>
                <div class="flex flex-wrap justify-between gap-3"><strong>{{ Number::currency($order->total_amount, 'IDR', 'id') }}</strong>
                    @if (! in_array($order->status, ['delivered', 'cancelled'], true))
                        <form method="POST" action="{{ route('admin.cafe-orders.update', $order) }}" class="flex gap-2">@csrf @method('PATCH')<select name="status" class="input max-w-48">@foreach (['preparing' => 'Disiapkan', 'ready' => 'Siap diantar', 'delivered' => 'Diantar', 'cancelled' => 'Dibatalkan'] as $value => $label)<option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>@endforeach</select><button class="px-3 py-2 bg-primary text-primary-foreground text-xs">Simpan</button></form>
                    @endif
                </div>
            </article>
        @empty
            <div class="bg-card border border-border p-8 text-muted-foreground">Belum ada pesanan kafe.</div>
        @endforelse
        {{ $orders->links() }}
    </div>
@endsection
