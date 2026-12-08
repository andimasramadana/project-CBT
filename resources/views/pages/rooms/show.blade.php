@extends('layouts.app')

@section('title', $room->name.' — Wikrama Hotel Bogor')
@section('description', $room->description)

@section('content')
    <section class="pt-24">
        <div class="aspect-[21/9] md:aspect-[21/8] overflow-hidden">
            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
        </div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-[1fr_360px] gap-12">
            <div>
                <a href="{{ route('home') }}" class="text-sm text-muted-foreground hover:text-primary">← Kembali ke Beranda</a>
                <div class="text-[10px] uppercase tracking-widest text-accent mt-6 mb-2">{{ $room->type }}</div>
                <h1 class="font-serif text-5xl mb-4">{{ $room->name }}</h1>
                <div class="flex flex-wrap gap-6 text-sm text-foreground/80 mb-8">
                    <span class="flex items-center gap-2"><x-icon name="bed" class="w-4 h-4 text-primary" />{{ $room->bed }}</span>
                    <span class="flex items-center gap-2"><x-icon name="maximize" class="w-4 h-4 text-primary" />{{ $room->size }} m²</span>
                    <span class="flex items-center gap-2"><x-icon name="users" class="w-4 h-4 text-primary" />{{ $room->capacity }} tamu</span>
                </div>
                <p class="text-muted-foreground leading-relaxed text-lg mb-10">{{ $room->description }}</p>
                <h2 class="font-serif text-2xl mb-4">Fasilitas Kamar</h2>
                <ul class="grid grid-cols-2 gap-3 mb-10">
                    @foreach ($room->amenities as $amenity)
                        <li class="flex items-center gap-2 text-sm"><x-icon name="check" class="w-4 h-4 text-primary" />{{ $amenity->name }}</li>
                    @endforeach
                </ul>
                <h2 class="font-serif text-2xl mb-4">Kebijakan</h2>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li>Check-in mulai pukul 14:00, Check-out maksimal pukul 12:00.</li>
                    <li>Pembatalan gratis hingga 24 jam sebelum check-in.</li>
                    <li>Anak di bawah 6 tahun gratis menginap bersama orang tua.</li>
                </ul>
            </div>
            <aside class="md:sticky md:top-24 self-start bg-card border border-border rounded-sm p-6 shadow-[var(--shadow-soft)]">
                <div class="text-sm text-muted-foreground">Mulai dari</div>
                <div class="font-serif text-4xl text-primary mt-1">{{ Number::currency($room->price, 'IDR', 'id') }}</div>
                <div class="text-xs text-muted-foreground mb-6">per malam, sudah termasuk pajak</div>
                <a href="{{ route('booking.create', ['room' => $room->id]) }}" class="block text-center w-full px-6 py-3 bg-primary text-primary-foreground rounded-sm hover:bg-primary/90">Pesan Kamar Ini</a>
                <div class="text-xs text-muted-foreground text-center mt-4">Konfirmasi instan · Tanpa biaya tersembunyi</div>
            </aside>
        </div>
    </section>
@endsection
