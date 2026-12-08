@extends('layouts.app')
@section('title', 'Masuk — Wikrama Hotel Bogor')
@section('content')
    <section class="pt-32 pb-16 min-h-[70vh] bg-secondary/30 px-6">
        <form method="POST" action="{{ route('login.store') }}" class="max-w-md mx-auto bg-card border border-border p-8 shadow-[var(--shadow-soft)] space-y-5">
            @csrf
            <div>
                <p class="text-xs uppercase tracking-widest text-accent mb-2">Akun Wikrama</p>
                <h1 class="font-serif text-4xl">Masuk</h1>
                <p class="text-sm text-muted-foreground mt-2">Masuk sebagai tamu, admin, atau penjaga kafe.</p>
            </div>
            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input">
                @error('email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="block text-sm mb-1">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
                @error('password')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-muted-foreground">
                <input name="remember" type="checkbox" value="1" class="accent-primary"> Ingat saya
            </label>
            <button type="submit" class="w-full py-3 bg-primary text-primary-foreground">Masuk</button>
            <p class="text-sm text-center text-muted-foreground">Belum punya akun? <a href="{{ route('register') }}" class="text-primary underline">Daftar</a></p>
        </form>
    </section>
@endsection
