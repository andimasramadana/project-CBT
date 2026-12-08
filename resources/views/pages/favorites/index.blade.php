@extends('layouts.app')

@section('title', 'Kamar Tersimpan — Wikrama Hotel Bogor')

@section('content')
    <main class="flex-1 pt-32 pb-24 px-6 max-w-7xl mx-auto w-full">
        <h1 class="font-serif text-4xl md:text-5xl mb-3">Kamar Tersimpan</h1>
        <p class="text-muted-foreground mb-12">Rencanakan liburan Anda selanjutnya dengan kamar-kamar favorit ini.</p>
        @if ($rooms->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 bg-card rounded-xl border border-border text-center shadow-sm">
                <x-icon name="heart-crack" class="w-16 h-16 text-muted-foreground mb-4 opacity-50" />
                <h2 class="text-2xl font-serif mb-2">Belum ada yang disimpan</h2>
                <p class="text-muted-foreground mb-8 max-w-md">Silakan telusuri akomodasi kami dan klik ikon hati untuk menyimpannya di sini.</p>
                <a href="{{ route('home') }}" class="px-6 py-3 bg-primary text-primary-foreground font-medium rounded-md hover:bg-primary/90 transition-colors">Mulai Cari Kamar</a>
            </div>
        @else
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($rooms as $room)
                    <x-room-card :room="$room" />
                @endforeach
            </div>
        @endif
    </main>
@endsection
