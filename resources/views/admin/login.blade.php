<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Wikrama Hotel Bogor</title>
    <link rel="icon" href="{{ asset('assets/hotel/wikrama-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-secondary/40 px-6">
    <form method="POST" action="{{ route('admin.login.store') }}" class="w-full max-w-md bg-card border border-border rounded-sm p-8 shadow-[var(--shadow-soft)]">
        @csrf
        <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('assets/hotel/wikrama-logo.png') }}" alt="" class="w-12 h-12">
            <div><h1 class="font-serif text-2xl">Wikrama Hotel</h1><p class="text-xs uppercase tracking-widest text-accent">Admin Panel</p></div>
        </div>
        <div class="space-y-4">
            <label class="block text-sm">Email admin<input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input mt-1.5"></label>
            <label class="block text-sm">Kata sandi<input name="password" type="password" required autocomplete="current-password" class="input mt-1.5"></label>
            <label class="flex items-center gap-2 text-sm text-muted-foreground"><input name="remember" type="checkbox" value="1" class="accent-primary"> Ingat saya</label>
            @if ($errors->any())
                <p class="text-sm text-red-700" role="alert">{{ $errors->first() }}</p>
            @endif
            <button type="submit" class="w-full py-3 bg-primary text-primary-foreground rounded-sm font-medium hover:bg-primary/90">Masuk</button>
        </div>
        <a href="{{ route('home') }}" class="block text-center text-xs text-muted-foreground mt-6 hover:text-primary">Kembali ke website</a>
    </form>
</body>
</html>
