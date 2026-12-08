@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <div class="text-xs uppercase tracking-[0.3em] text-accent mb-2">Operasional</div>
        <h1 class="font-serif text-4xl">Dashboard</h1>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-10">
        @foreach ([
            'Tipe kamar' => $counts['room_types'],
            'Unit kamar' => $counts['rooms'],
            'Reservasi' => $counts['reservations'],
            'Pembayaran menunggu' => $counts['pending_payments'],
            'Pesanan kafe' => $counts['cafe_orders'],
            'Pesan belum dibaca' => $counts['unread_messages'],
        ] as $label => $count)
            <div class="bg-card border border-border p-5 shadow-sm"><div class="text-xs uppercase tracking-widest text-muted-foreground">{{ $label }}</div><div class="font-serif text-3xl mt-2">{{ number_format($count) }}</div></div>
        @endforeach
    </div>
    <section class="bg-card border border-border p-6 mb-8 overflow-x-auto">
        <h2 class="font-serif text-2xl mb-4">Reservasi Terbaru</h2>
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Kode</th><th class="py-3 pr-4">Tamu</th><th class="py-3 pr-4">Tanggal</th><th class="py-3 pr-4">Status</th></tr></thead>
            <tbody>
                @forelse ($reservations as $reservation)
                    <tr class="border-b border-border/70"><td class="py-3 pr-4 font-medium">{{ $reservation->booking_code }}</td><td class="py-3 pr-4">{{ $reservation->guest?->name }}</td><td class="py-3 pr-4">{{ $reservation->check_in?->format('d M Y') }} – {{ $reservation->check_out?->format('d M Y') }}</td><td class="py-3 pr-4">{{ ucfirst($reservation->status) }}</td></tr>
                @empty
                    <tr><td class="py-5 text-muted-foreground" colspan="4">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <section class="grid lg:grid-cols-2 gap-8">
        <div class="bg-card border border-border p-6 overflow-x-auto">
            <h2 class="font-serif text-2xl mb-4">Pesanan Kafe</h2>
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Pesanan</th><th class="py-3 pr-4">Tamu / Kamar</th><th class="py-3">Status</th></tr></thead>
                <tbody>
                    @forelse ($cafeOrders as $order)
                        <tr class="border-b border-border/70"><td class="py-3 pr-4">#{{ $order->id }}</td><td class="py-3 pr-4">{{ $order->guest_name }} / {{ $order->room_number }}</td><td class="py-3">{{ ucfirst($order->status) }}</td></tr>
                    @empty
                        <tr><td class="py-5 text-muted-foreground" colspan="3">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-card border border-border p-6">
            <h2 class="font-serif text-2xl mb-4">Pesan Kontak Terbaru</h2>
            <div class="space-y-4">
                @forelse ($messages as $message)
                    <article class="border-b border-border/70 pb-4"><div class="flex justify-between gap-4"><strong>{{ $message->name }}</strong><span class="text-xs text-muted-foreground">{{ $message->created_at?->format('d M Y') }}</span></div><div class="text-xs text-muted-foreground">{{ $message->email }}</div><p class="text-sm mt-2">{{ $message->message }}</p></article>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada pesan.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
