@extends('layouts.app')

@section('title', 'Wikrama Hotel Bogor — Penginapan Elegan di Kota Hujan')

@section('content')
    <section class="relative min-h-screen flex items-center pb-20 pt-32 overflow-hidden">
        <img src="{{ asset('assets/hotel/hero-hotel.jpg') }}" alt="Wikrama Hotel Bogor" class="absolute inset-0 w-full h-full object-cover animate-in zoom-in-105 duration-[2000ms] ease-out fill-mode-forwards" width="1920" height="1280">
        <div class="absolute inset-0 bg-black/40 animate-in fade-in duration-1000"></div>
        <div class="absolute inset-0 animate-in fade-in duration-1000 delay-300" style="background: var(--gradient-hero)"></div>
        <div class="relative max-w-7xl mx-auto px-6 w-full">
            <div class="max-w-2xl text-background">
                <div class="text-xs uppercase tracking-[0.3em] text-accent mb-4 animate-in fade-in slide-in-from-bottom-4 duration-1000 fill-mode-both" style="animation-delay: 100ms">Bogor · Sejak 2010</div>
                <h1 class="font-serif text-5xl md:text-7xl leading-[1.05] mb-6 animate-in fade-in slide-in-from-bottom-6 duration-1000 fill-mode-both" style="animation-delay: 300ms">Ketenangan di Tengah Kota Hujan</h1>
                <p class="text-lg text-background/85 max-w-lg leading-relaxed animate-in fade-in slide-in-from-bottom-4 duration-1000 fill-mode-both" style="animation-delay: 500ms">
                    Rasakan kehangatan menginap di Wikrama Hotel — sebuah peraduan elegan dengan sentuhan tropis khas Bogor.
                </p>
            </div>
        </div>
    </section>

    <section class="py-24 bg-background">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="text-xs uppercase tracking-[0.3em] text-accent mb-4">Selamat Datang</div>
            <h2 class="font-serif text-4xl md:text-5xl mb-6">Penginapan dengan Jiwa</h2>
            <p class="text-muted-foreground leading-relaxed text-lg">Setiap sudut Wikrama Hotel dirancang untuk membuat Anda merasa di rumah.</p>
        </div>
    </section>

    <section class="py-24 bg-secondary/30">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-end justify-between mb-10 flex-wrap gap-4">
                <div><h2 class="font-serif text-4xl md:text-5xl">Akomodasi Pilihan</h2></div>
                <a href="{{ route('rooms.index') }}" class="text-sm text-primary hover:text-primary/70 underline underline-offset-4 font-medium">Lihat semua kamar →</a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($rooms as $room)
                    <x-room-card :room="$room" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
