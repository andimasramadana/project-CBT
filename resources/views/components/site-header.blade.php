@php
    $favoriteCount = count(array_unique(array_map('intval', session('favorites', []))));
    $navItems = [
        [
            'label' => 'Beranda',
            'url' => route('home'),
            'active' => request()->routeIs('home'),
        ],
        [
            'label' => 'Kamar',
            'url' => route('rooms.index'),
            'active' => request()->routeIs('rooms.*'),
        ],
        [
            'label' => 'Cafe',
            'url' => route('cafe.index'),
            'active' => request()->routeIs('cafe.*'),
        ],
        [
            'label' => 'Pesanan Saya',
            'url' => route('orders.history'),
            'active' => request()->routeIs('orders.*'),
        ],
        [
            'label' => 'Tentang',
            'url' => route('about'),
            'active' => request()->routeIs('about'),
        ],
        [
            'label' => 'Kontak',
            'url' => route('contact'),
            'active' => request()->routeIs('contact'),
        ],
    ];
    $favoritesActive = request()->routeIs('favorites.*');
@endphp

<header
    data-site-header
    data-home="{{ request()->routeIs('home') ? 'true' : 'false' }}"
    class="fixed top-4 md:top-6 left-0 right-0 z-50 px-4 md:px-8 w-full flex justify-center"
>
    <div data-header-shell class="relative w-full max-w-6xl h-16 md:h-[72px] px-4 md:px-6 flex items-center justify-between gap-3 rounded-full border backdrop-blur-lg shadow-lg transition-all duration-300">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
            <img src="{{ asset('assets/hotel/wikrama-logo.png') }}" alt="Wikrama Logo" class="w-9 h-9 md:w-10 md:h-10 object-contain drop-shadow-sm group-hover:scale-105 transition-transform">
            <span class="hidden sm:block">
                <span data-logo-name class="block font-serif text-lg md:text-xl leading-none transition-colors">Wikrama Hotel</span>
                <span data-logo-place class="block text-[9px] md:text-[10px] uppercase tracking-[0.2em] mt-1 transition-colors">Bogor</span>
            </span>
        </a>

        <nav data-desktop-nav class="hidden md:flex items-center gap-1 bg-background/5 border border-border/60 backdrop-blur-lg py-1 px-1 rounded-full shadow-sm transition-colors">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    data-active="{{ $item['active'] ? 'true' : 'false' }}"
                    class="site-nav-link relative cursor-pointer text-sm font-semibold px-3.5 lg:px-5 py-2 rounded-full transition-colors {{ $item['active'] ? 'bg-muted text-primary' : 'text-foreground/80 hover:text-primary' }}"
                >
                    <span>{{ $item['label'] }}</span>
                    @if ($item['active'])
                        <span data-tubelight-lamp aria-hidden="true" class="pointer-events-none absolute inset-0 w-full bg-primary/5 rounded-full -z-10">
                            <span data-tubelight-bar class="absolute -top-2 left-1/2 -translate-x-1/2 w-8 h-1 bg-primary rounded-t-full">
                                <span data-tubelight-glow class="absolute w-12 h-6 bg-primary/20 rounded-full blur-md -top-2 -left-2"></span>
                                <span data-tubelight-glow class="absolute w-8 h-6 bg-primary/20 rounded-full blur-md -top-1"></span>
                                <span data-tubelight-glow class="absolute w-4 h-4 bg-primary/20 rounded-full blur-sm top-0 left-2"></span>
                            </span>
                        </span>
                    @endif
                </a>
            @endforeach

            <a
                href="{{ route('favorites.index') }}"
                data-active="{{ $favoritesActive ? 'true' : 'false' }}"
                class="site-nav-link relative cursor-pointer p-2 rounded-full transition-colors group {{ $favoritesActive ? 'bg-muted text-primary' : 'text-foreground/80 hover:text-primary' }}"
                title="Kamar Tersimpan"
            >
                <x-icon name="heart" class="w-[18px] h-[18px] transition-all group-hover:fill-red-500/20" />
                @if ($favoriteCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center animate-in zoom-in">{{ $favoriteCount }}</span>
                @endif
                @if ($favoritesActive)
                    <span data-tubelight-lamp aria-hidden="true" class="pointer-events-none absolute inset-0 w-full bg-primary/5 rounded-full -z-10">
                        <span data-tubelight-bar class="absolute -top-2 left-1/2 -translate-x-1/2 w-6 h-1 bg-primary rounded-t-full">
                            <span data-tubelight-glow class="absolute w-10 h-5 bg-primary/20 rounded-full blur-md -top-2 -left-2"></span>
                            <span data-tubelight-glow class="absolute w-6 h-5 bg-primary/20 rounded-full blur-md -top-1"></span>
                            <span data-tubelight-glow class="absolute w-4 h-4 bg-primary/20 rounded-full blur-sm top-0 left-1"></span>
                        </span>
                    </span>
                @endif
            </a>
        </nav>

        <div class="hidden md:flex items-center gap-2 shrink-0">
            @guest
                <div data-auth-group class="flex items-center gap-1 p-1 rounded-full border border-border/50 bg-background/10 backdrop-blur-md">
                    <a
                        href="{{ route('login') }}"
                        data-auth-login
                        class="px-4 py-1.5 text-sm font-semibold rounded-full border border-transparent transition-colors"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        data-auth-register
                        class="px-4 py-1.5 text-sm font-semibold rounded-full border transition-colors"
                    >
                        Daftar
                    </a>
                </div>
            @else
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" data-auth-login class="px-4 py-2 text-sm font-semibold rounded-full transition-colors">Admin</a>
                @elseif (auth()->user()->isCafeStaff())
                    <a href="{{ route('cafe-manager.menu-items.index') }}" data-auth-login class="px-4 py-2 text-sm font-semibold rounded-full transition-colors">Kelola Kafe</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" data-auth-register class="px-4 py-2 text-sm font-semibold rounded-full border transition-colors cursor-pointer">Keluar</button>
                </form>
            @endguest
            <a href="{{ route('booking.create') }}" class="px-5 py-2.5 bg-primary text-primary-foreground text-sm font-semibold rounded-full hover:bg-primary/90 transition-all shadow-sm whitespace-nowrap">
                Pesan Sekarang
            </a>
        </div>

        <button data-menu-toggle type="button" class="md:hidden p-2 rounded-full transition-colors" aria-label="Buka menu" aria-expanded="false">
            <x-icon name="menu" class="w-6 h-6" />
        </button>

        <nav data-mobile-nav class="hidden md:hidden absolute top-full mt-3 left-0 w-full bg-background/95 text-foreground backdrop-blur-2xl border border-border/60 p-5 flex-col gap-3 animate-in fade-in slide-in-from-top-4 shadow-2xl rounded-3xl">
            <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors {{ request()->routeIs('home') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Beranda</a>
            <a href="{{ route('rooms.index') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors {{ request()->routeIs('rooms.*') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Kamar</a>
            <a href="{{ route('cafe.index') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors flex items-center gap-2 {{ request()->routeIs('cafe.*') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Cafe &amp; Resto <x-icon name="coffee" class="w-4 h-4 text-orange-500" /></a>
            <a href="{{ route('orders.history') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors {{ request()->routeIs('orders.*') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Pesanan Saya</a>
            <a href="{{ route('about') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors {{ request()->routeIs('about') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Tentang</a>
            <a href="{{ route('contact') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors {{ request()->routeIs('contact') ? 'bg-muted text-primary font-semibold' : 'text-foreground/80 hover:bg-muted/60 hover:text-primary' }}">Kontak</a>
            <a href="{{ route('favorites.index') }}" class="px-4 py-2.5 rounded-full text-base font-medium transition-colors flex items-center justify-between text-red-500 {{ $favoritesActive ? 'bg-red-500/10 font-semibold' : 'hover:bg-red-500/5' }}">
                <span class="flex items-center gap-2">Favorit Tersimpan <x-icon name="heart" class="w-[18px] h-[18px] fill-red-500" /></span>
                @if ($favoriteCount > 0)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $favoriteCount }}</span>
                @endif
            </a>
            <hr class="border-border/50 my-1">
            @guest
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login') }}" class="py-2.5 px-4 text-center text-sm font-semibold rounded-full border border-border text-foreground hover:bg-muted transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="py-2.5 px-4 text-center text-sm font-semibold rounded-full bg-secondary text-secondary-foreground hover:bg-secondary/80 transition-colors">Daftar</a>
                </div>
            @else
                <div class="flex flex-col gap-2">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="py-2.5 px-4 text-center text-sm font-semibold rounded-full border border-border text-foreground hover:bg-muted transition-colors">Panel Admin</a>
                    @elseif (auth()->user()->isCafeStaff())
                        <a href="{{ route('cafe-manager.menu-items.index') }}" class="py-2.5 px-4 text-center text-sm font-semibold rounded-full border border-border text-foreground hover:bg-muted transition-colors">Kelola Menu Kafe</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 text-center text-sm font-semibold rounded-full border border-border text-foreground hover:bg-muted transition-colors cursor-pointer">Keluar</button>
                    </form>
                </div>
            @endguest
            <a href="{{ route('booking.create') }}" class="w-full py-3 mt-1 bg-primary text-primary-foreground text-center rounded-full text-sm font-semibold shadow-sm hover:bg-primary/90 transition-colors">Pesan Sekarang</a>
        </nav>
    </div>
</header>
