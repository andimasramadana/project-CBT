@extends('layouts.app')

@section('title', 'Kamar — Wikrama Hotel Bogor')
@section('description', 'Pilihan kamar Wikrama Hotel Bogor: Deluxe, Superior, dan Family Suite dengan harga terbaik.')

@section('content')
    <section class="pt-32 pb-12 bg-secondary/40">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-xs uppercase tracking-[0.3em] text-accent mb-3">Akomodasi</div>
            <h1 class="font-serif text-5xl md:text-6xl">Kamar Kami</h1>
            <p class="text-muted-foreground mt-4 max-w-xl">Setiap kamar dirancang dengan detail dan kenyamanan terbaik untuk membuat menginap Anda terasa istimewa.</p>
        </div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-7xl mx-auto px-6 space-y-12">
            @forelse ($rooms as $index => $room)
                <article class="grid md:grid-cols-2 gap-10 items-center {{ $index % 2 === 1 ? 'md:[&>:first-child]:order-2' : '' }}">
                    <a href="{{ route('rooms.show', $room) }}" class="aspect-[4/3] overflow-hidden rounded-sm shadow-[var(--shadow-soft)]">
                        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" loading="lazy" width="1280" height="896" class="w-full h-full object-cover">
                    </a>
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-accent mb-2">{{ $room->type }}</div>
                        <h2 class="font-serif text-4xl mb-4"><a href="{{ route('rooms.show', $room) }}">{{ $room->name }}</a></h2>
                        <p class="text-muted-foreground leading-relaxed mb-6">{{ $room->description }}</p>
                        <div class="flex flex-wrap gap-6 text-sm mb-6 text-foreground/80">
                            <span class="flex items-center gap-2"><x-icon name="bed" class="w-4 h-4 text-primary" />{{ $room->bed }}</span>
                            <span class="flex items-center gap-2"><x-icon name="maximize" class="w-4 h-4 text-primary" />{{ $room->size }} m²</span>
                            <span class="flex items-center gap-2"><x-icon name="users" class="w-4 h-4 text-primary" />{{ $room->capacity }} tamu</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-8">
                            @foreach ($room->amenities as $amenity)
                                <span class="text-xs px-3 py-1 bg-secondary text-secondary-foreground rounded-sm">{{ $amenity->name }}</span>
                            @endforeach
                        </div>
                        <div class="flex items-center pt-6 border-t border-border">
                            <div>
                                <span class="font-serif text-3xl text-primary">{{ Number::currency($room->price, 'IDR', 'id') }}</span>
                                <span class="text-sm text-muted-foreground"> /malam</span>
                            </div>
                        </div>
                        <a href="{{ route('rooms.show', $room) }}" class="inline-block mt-5 text-sm text-primary underline underline-offset-4">Lihat detail kamar</a>
                    </div>
                </article>
            @empty
                <p class="text-center text-muted-foreground py-20">Informasi kamar belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
