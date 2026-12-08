@extends('layouts.app')

@section('title', 'Kontak — Wikrama Hotel Bogor')
@section('description', 'Hubungi tim Wikrama Hotel Bogor untuk reservasi dan informasi lebih lanjut.')

@section('content')
    <section class="pt-32 pb-16 bg-secondary/40">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-xs uppercase tracking-[0.3em] text-accent mb-3">Kontak</div>
            <h1 class="font-serif text-5xl md:text-6xl">Hubungi Kami</h1>
        </div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-5xl mx-auto px-6 grid md:grid-cols-2 gap-12">
            <div class="space-y-6">
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-primary shrink-0"><x-icon name="map-pin" class="w-5 h-5" /></div>
                    <div><div class="text-xs uppercase tracking-widest text-accent mb-1">Alamat</div><div class="text-foreground">{{ $settings->get('address', 'Jalan Raya Wangun, Kelurahan Sindangsari, Kecamatan Bogor Timur, Kota Bogor') }}</div></div>
                </div>
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-primary shrink-0"><x-icon name="phone" class="w-5 h-5" /></div>
                    <div><div class="text-xs uppercase tracking-widest text-accent mb-1">Telepon</div><div class="text-foreground">{{ $settings->get('phone', '+62857 7201 3534') }}</div></div>
                </div>
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-primary shrink-0"><x-icon name="mail" class="w-5 h-5" /></div>
                    <div><div class="text-xs uppercase tracking-widest text-accent mb-1">Email</div><div class="text-foreground">{{ $settings->get('email', 'reservasi@wikrama.sch.id') }}</div></div>
                </div>
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-primary shrink-0"><x-icon name="clock" class="w-5 h-5" /></div>
                    <div><div class="text-xs uppercase tracking-widest text-accent mb-1">Resepsionis</div><div class="text-foreground">{{ $settings->get('reception_hours', 'Buka 24 jam setiap hari') }}</div></div>
                </div>
            </div>
            <form method="POST" action="{{ route('contact.store') }}" class="bg-card border border-border rounded-sm p-8 space-y-4 shadow-[var(--shadow-soft)]">
                @csrf
                <h2 class="font-serif text-2xl">Kirim Pesan</h2>
                @if ($errors->any())
                    <div class="text-sm text-red-700 bg-red-50 p-3" role="alert">{{ $errors->first() }}</div>
                @endif
                <input name="name" required value="{{ old('name') }}" placeholder="Nama lengkap" class="w-full px-4 py-3 bg-background border border-border rounded-sm text-sm outline-none focus:border-primary">
                <input name="email" required type="email" value="{{ old('email') }}" placeholder="Email" class="w-full px-4 py-3 bg-background border border-border rounded-sm text-sm outline-none focus:border-primary">
                <textarea name="message" required rows="5" placeholder="Pesan Anda" class="w-full px-4 py-3 bg-background border border-border rounded-sm text-sm outline-none focus:border-primary resize-none">{{ old('message') }}</textarea>
                <button type="submit" class="w-full py-3 bg-primary text-primary-foreground rounded-sm text-sm hover:bg-primary/90">Kirim</button>
            </form>
        </div>
    </section>
@endsection
