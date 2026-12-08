@extends('layouts.app')
@section('title', 'Daftar — Wikrama Hotel Bogor')
@section('content')
    <section class="pt-32 pb-16 min-h-[70vh] bg-secondary/30 px-6">
        <form method="POST" action="{{ route('register.store') }}" class="max-w-md mx-auto bg-card border border-border p-8 shadow-[var(--shadow-soft)] space-y-5">
            @csrf
            <div>
                <p class="text-xs uppercase tracking-widest text-accent mb-2">Akun Tamu</p>
                <h1 class="font-serif text-4xl">Daftar</h1>
                <p class="text-sm text-muted-foreground mt-2">Buat akun tamu untuk Wikrama Hotel.</p>
            </div>
            <div>
                <label for="name" class="block text-sm mb-1">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="input">
                @error('name')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input">
                @error('email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="block text-sm mb-1">Kata sandi</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="input">
                @error('password')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm mb-1">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="input">
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-primary-foreground">Buat akun</button>
            <p class="text-sm text-center text-muted-foreground">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary underline">Masuk</a></p>
        </form>
    </section>
@endsection
