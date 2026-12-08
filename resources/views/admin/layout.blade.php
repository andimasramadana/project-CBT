<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Wikrama Hotel Bogor</title>
    <link rel="icon" href="{{ asset('assets/hotel/wikrama-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-secondary/30 text-foreground">
    <header class="bg-foreground text-background">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="font-serif text-xl">Wikrama Hotel <span class="text-accent text-sm">/ Admin</span></a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="text-background/80 hover:text-accent">Lihat website</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-background/80 hover:text-accent">Keluar</button></form>
            </div>
        </div>
    </header>
    <main class="max-w-7xl mx-auto px-6 py-10">
        @if (session('status'))<div class="mb-6 p-4 bg-card border border-border text-sm" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mb-6 p-4 bg-red-50 border border-red-200 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <nav class="flex flex-wrap gap-2 mb-8 text-xs">
            @foreach ([
                'dashboard' => ['Dashboard', 'admin.dashboard'],
                'amenities' => ['Fasilitas', 'admin.amenities.index'],
                'room types' => ['Tipe kamar', 'admin.room-types.index'],
                'rooms' => ['Unit kamar', 'admin.rooms.index'],
                'reservations' => ['Reservasi', 'admin.reservations.index'],
                'payments' => ['Pembayaran', 'admin.payments.index'],
                'guests' => ['Tamu', 'admin.guests.index'],
                'menu categories' => ['Kategori menu', 'admin.menu-categories.index'],
                'menu items' => ['Menu', 'admin.menu-items.index'],
                'cafe staff' => ['Penjaga kafe', 'admin.cafe-staff.index'],
                'cafe orders' => ['Pesanan kafe', 'admin.cafe-orders.index'],
                'contact messages' => ['Pesan kontak', 'admin.contact-messages.index'],
                'reviews' => ['Ulasan', 'admin.reviews.index'],
                'settings' => ['Pengaturan', 'admin.settings.edit'],
            ] as [$label, $routeName])
                <a href="{{ route($routeName) }}" class="px-3 py-2 bg-card border border-border hover:border-primary hover:text-primary">{{ $label }}</a>
            @endforeach
        </nav>
        @yield('content')
    </main>
</body>
</html>
