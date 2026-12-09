@extends('admin.layout')
@section('title', 'Reservasi')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Operasional</p><h1 class="font-serif text-4xl">Reservasi</h1></div>
    <div class="space-y-4">
        @forelse ($reservations as $reservation)
            <article class="bg-card border border-border p-5">
                <div class="flex flex-wrap justify-between gap-4 mb-4">
                    <div><h2 class="font-semibold">{{ $reservation->booking_code }}</h2><p class="text-sm text-muted-foreground">{{ $reservation->guest?->name }} · {{ $reservation->guest?->email }} · {{ $reservation->guest?->phone }}</p></div>
                    <span class="text-sm font-medium">{{ ucfirst($reservation->status) }} · {{ ucfirst($reservation->payments->first()?->status ?? 'belum dibayar') }}</span>
                </div>
                <div class="text-sm grid sm:grid-cols-3 gap-2 mb-4">
                    <span>{{ $reservation->items->first()?->room_name }}</span>
                    <span>{{ $reservation->check_in?->format('d M Y') }} – {{ $reservation->check_out?->format('d M Y') }} · Check-out {{ $reservation->checkout_time ?: '12:00' }}</span>
                    <span>{{ Number::currency($reservation->payments->first()?->amount ?? 0, 'IDR', 'id') }}</span>
                </div>
                @php($transitions = ['pending' => ['confirmed' => 'Konfirmasi', 'cancelled' => 'Batalkan'], 'confirmed' => ['checked_in' => 'Check-in', 'completed' => 'Check-out / Selesaikan', 'cancelled' => 'Batalkan'], 'checked_in' => ['completed' => 'Check-out / Selesaikan'], 'completed' => [], 'cancelled' => []][$reservation->status] ?? [])
                @if ($transitions)
                    <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="flex flex-wrap items-center gap-3">
                        @csrf @method('PATCH')
                        <select name="status" required class="input max-w-xs">@foreach ($transitions as $status => $label)<option value="{{ $status }}">{{ $label }}</option>@endforeach</select>
                        <button class="px-4 py-2 bg-primary text-primary-foreground text-sm">Perbarui status</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="bg-card border border-border p-8 text-muted-foreground">Belum ada reservasi.</div>
        @endforelse
        {{ $reservations->links() }}
    </div>
@endsection
