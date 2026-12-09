@extends('layouts.app')

@section('title', 'Pesanan Saya — Wikrama Hotel Bogor')
@section('description', 'Lihat riwayat booking kamar dan pesanan kafe Anda.')

@section('content')
    @php
        $hasOrders = $reservations->isNotEmpty() || $cafeOrders->isNotEmpty();
        $reservationStatuses = [
            'pending' => ['Menunggu konfirmasi', 'bg-amber-100 text-amber-800'],
            'confirmed' => ['Dikonfirmasi', 'bg-emerald-100 text-emerald-800'],
            'checked_in' => ['Sedang menginap', 'bg-blue-100 text-blue-800'],
            'completed' => ['Selesai', 'bg-secondary text-secondary-foreground'],
            'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-800'],
        ];
        $orderStatuses = [
            'pending' => ['Diproses', 'bg-amber-100 text-amber-800'],
            'preparing' => ['Disiapkan', 'bg-blue-100 text-blue-800'],
            'ready' => ['Siap diantar', 'bg-emerald-100 text-emerald-800'],
            'delivered' => ['Sudah diantar', 'bg-emerald-100 text-emerald-800'],
            'completed' => ['Selesai', 'bg-secondary text-secondary-foreground'],
            'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-800'],
        ];
    @endphp

    <section class="bg-secondary/40 pt-32 pb-12">
        <div class="mx-auto max-w-5xl px-6">
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-primary">Akun Anda</p>
            <h1 class="font-serif text-4xl md:text-5xl">Pesanan Saya</h1>
            <p class="mt-3 max-w-2xl text-sm text-muted-foreground">Pantau booking kamar dan pesanan kafe Anda, termasuk nomor kamar dan status terbaru.</p>
        </div>
    </section>

    <section class="flex-1 bg-background py-12 md:py-16">
        <div class="mx-auto max-w-5xl space-y-12 px-6">
            @if (! $hasOrders)
                <div class="rounded-sm border border-border bg-card px-6 py-16 text-center shadow-[var(--shadow-soft)]">
                    <x-icon name="receipt-text" class="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                    <h2 class="font-serif text-2xl">Belum ada riwayat pesanan</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm text-muted-foreground">Booking kamar atau pesan menu kafe untuk melihat detailnya di halaman ini.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('booking.create') }}" class="rounded-sm bg-primary px-5 py-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90">Booking Kamar</a>
                        <a href="{{ route('cafe.index') }}" class="rounded-sm border border-border px-5 py-3 text-sm font-semibold hover:border-primary hover:text-primary">Lihat Menu Kafe</a>
                    </div>
                </div>
            @endif

            @if ($reservations->isNotEmpty())
                <div>
                    <div class="mb-5 flex items-end justify-between gap-4">
                        <div><p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary">Akomodasi</p><h2 class="mt-1 font-serif text-2xl md:text-3xl">Booking Kamar</h2></div>
                        <span class="text-sm text-muted-foreground">{{ $reservations->count() }} booking</span>
                    </div>
                    <div class="space-y-4">
                        @foreach ($reservations as $reservation)
                            @php
                                $reservationStatus = $reservationStatuses[$reservation->status] ?? [ucfirst($reservation->status), 'bg-secondary text-secondary-foreground'];
                                $payment = $reservation->payments->sortByDesc('id')->first();
                                $item = $reservation->items->first();
                            @endphp
                            <article class="overflow-hidden rounded-sm border border-border bg-card shadow-[var(--shadow-soft)]">
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4 md:px-6">
                                    <div><p class="text-xs text-muted-foreground">Kode booking</p><p class="mt-0.5 font-semibold tracking-wide">{{ $reservation->booking_code }}</p></div>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $reservationStatus[1] }}">{{ $reservationStatus[0] }}</span>
                                </div>
                                <div class="grid gap-5 p-5 sm:grid-cols-2 md:grid-cols-4 md:px-6">
                                    <div><p class="text-xs text-muted-foreground">Tipe kamar</p><p class="mt-1 font-medium">{{ $item?->room_name ?? '—' }}</p></div>
                                    <div><p class="text-xs text-muted-foreground">Nomor kamar</p><p class="mt-1 font-semibold text-primary">{{ $item?->room?->room_number ?? 'Ditentukan saat check-in' }}</p></div>
                                    <div><p class="text-xs text-muted-foreground">Check-in</p><p class="mt-1 font-medium">{{ $reservation->check_in?->format('d M Y') }}</p></div>
                                    <div><p class="text-xs text-muted-foreground">Check-out</p><p class="mt-1 font-medium">{{ $reservation->check_out?->format('d M Y') }}</p></div>
                                    <div><p class="text-xs text-muted-foreground">Jumlah tamu</p><p class="mt-1 font-medium">{{ $reservation->guest_count }} orang</p></div>
                                    <div><p class="text-xs text-muted-foreground">Pembayaran</p><p class="mt-1 font-medium">{{ ucfirst($payment?->status ?? 'belum tersedia') }}</p></div>
                                    <div class="sm:col-span-2"><p class="text-xs text-muted-foreground">Total</p><p class="mt-1 font-semibold">{{ Number::currency($payment?->amount ?? 0, 'IDR', 'id') }}</p></div>
                                </div>
                                <div class="flex justify-end border-t border-border px-5 py-3 md:px-6">
                                    <a href="{{ route('booking.confirmation', $reservation) }}" class="text-sm font-semibold text-primary hover:underline">Lihat detail booking</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($cafeOrders->isNotEmpty())
                <div>
                    <div class="mb-5 flex items-end justify-between gap-4">
                        <div><p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary">Restoran</p><h2 class="mt-1 font-serif text-2xl md:text-3xl">Pesanan Kafe</h2></div>
                        <span class="text-sm text-muted-foreground">{{ $cafeOrders->count() }} pesanan</span>
                    </div>
                    <div class="space-y-4">
                        @foreach ($cafeOrders as $order)
                            @php($orderStatus = $orderStatuses[$order->status] ?? [ucfirst($order->status), 'bg-secondary text-secondary-foreground'])
                            <article class="overflow-hidden rounded-sm border border-border bg-card shadow-[var(--shadow-soft)]">
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4 md:px-6">
                                    <div><p class="text-xs text-muted-foreground">Nomor pesanan</p><p class="mt-0.5 font-semibold">#{{ $order->id }} <span class="font-normal text-muted-foreground">· {{ $order->created_at?->format('d M Y, H:i') }}</span></p></div>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $orderStatus[1] }}">{{ $orderStatus[0] }}</span>
                                </div>
                                <div class="grid gap-5 p-5 sm:grid-cols-2 md:px-6">
                                    <div><p class="text-xs text-muted-foreground">Nomor kamar</p><p class="mt-1 text-lg font-semibold text-primary">{{ $order->room_number }}</p></div>
                                    <div><p class="text-xs text-muted-foreground">Pembayaran</p><p class="mt-1 font-medium">{{ ucfirst($order->payment_status) }}</p></div>
                                    <div class="sm:col-span-2"><p class="text-xs text-muted-foreground">Menu</p><ul class="mt-1 space-y-1 text-sm">@foreach ($order->items as $orderItem)<li>{{ $orderItem->quantity }}× {{ $orderItem->item_name }} <span class="text-muted-foreground">— {{ Number::currency($orderItem->subtotal, 'IDR', 'id') }}</span></li>@endforeach</ul></div>
                                    <div class="sm:col-span-2 border-t border-border pt-3"><p class="text-xs text-muted-foreground">Total pesanan</p><p class="mt-1 font-semibold">{{ Number::currency($order->total_amount, 'IDR', 'id') }}</p></div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
