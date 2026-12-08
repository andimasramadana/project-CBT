@extends('admin.layout')
@section('title', 'Ulasan')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Komunikasi</p><h1 class="font-serif text-4xl">Ulasan Tamu</h1></div>
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <article class="bg-card border border-border p-5">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ $review->guest?->name ?? 'Tamu' }}</h2>
                        <p class="text-sm text-muted-foreground">{{ $review->roomType?->name ?? 'Tipe kamar tidak tersedia' }} · {{ $review->rating }}/5</p>
                    </div>
                    <p class="text-xs text-muted-foreground">{{ $review->created_at?->format('d M Y H:i') }}</p>
                </div>
                <p class="text-sm mt-4 whitespace-pre-line">{{ $review->comment }}</p>
                <div class="flex flex-wrap items-center gap-4 mt-4">
                    <span class="text-xs">{{ $review->is_approved ? 'Ditampilkan' : 'Menunggu moderasi' }}</span>
                    <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="is_approved" value="{{ $review->is_approved ? '0' : '1' }}">
                        <button class="text-primary underline text-sm">{{ $review->is_approved ? 'Sembunyikan' : 'Setujui dan tampilkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-700 underline text-sm">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="bg-card border border-border p-8 text-muted-foreground">Belum ada ulasan.</div>
        @endforelse
        {{ $reviews->links() }}
    </div>
@endsection
