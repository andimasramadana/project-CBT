@extends('layouts.app')

@section('title', 'Tentang — Wikrama Hotel Bogor')
@section('description', 'Tentang Wikrama Hotel Bogor — penginapan boutique dengan kehangatan keramahan Nusantara.')

@section('content')
    <section class="pt-32 pb-16 bg-secondary/40">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-xs uppercase tracking-[0.3em] text-accent mb-3">Tentang Kami</div>
            <h1 class="font-serif text-5xl md:text-6xl">Cerita di Balik Wikrama</h1>
        </div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-4xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-start">
            <div class="aspect-[4/5] overflow-hidden rounded-sm shadow-[var(--shadow-soft)]">
                <img src="{{ asset('assets/hotel/hero-hotel.jpg') }}" alt="Wikrama Hotel" loading="lazy" class="w-full h-full object-cover">
            </div>
            <div class="space-y-5 text-muted-foreground leading-relaxed">
                <p>Wikrama Hotel berdiri pada tahun 2010 sebagai sebuah penginapan boutique di Bogor — kota yang dikenal dengan hujan, kebun raya, dan kehangatan penduduknya.</p>
                <p>Filosofi kami sederhana: setiap tamu adalah keluarga. Karena itu, setiap detail di hotel kami — mulai dari pemilihan kopi pagi, tekstur seprai, hingga senyum staf di resepsionis — dirancang untuk membuat Anda merasa diterima.</p>
                <p>Kami percaya bahwa menginap bukan sekadar tidur di kamar lain, tetapi pengalaman yang membentuk kenangan perjalanan Anda.</p>
            </div>
        </div>
    </section>
@endsection
