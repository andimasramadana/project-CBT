<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Wikrama Hotel Bogor — penginapan elegan di Kota Hujan.')">
    <title>@yield('title', 'Wikrama Hotel Bogor')</title>
    <link rel="icon" href="{{ asset('assets/hotel/wikrama-logo.png') }}">
    <script>
        try {
            const navigation = window.performance.getEntriesByType('navigation')[0];
            const hasVisited = window.sessionStorage.getItem('wikrama:has-visited') === 'true';

            if (!hasVisited || navigation?.type === 'reload') {
                document.documentElement.dataset.showLoading = 'true';
            }

            window.sessionStorage.setItem('wikrama:has-visited', 'true');
        } catch (error) {
            document.documentElement.dataset.showLoading = 'true';
            console.warn('Status kunjungan tidak dapat disimpan di penyimpanan tab.', error);
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div data-loading-screen class="fixed inset-0 z-[9999] bg-white flex flex-col items-center justify-center transition-opacity duration-500">
        <div class="relative mb-8">
            <div class="absolute inset-0 bg-primary/20 blur-3xl rounded-full animate-pulse"></div>
            <img src="{{ asset('assets/hotel/wikrama-logo.png') }}" alt="Wikrama Logo" class="w-24 h-24 md:w-32 md:h-32 object-contain relative animate-bounce">
        </div>
        <div class="text-center mb-6">
            <h2 class="font-serif text-2xl font-bold tracking-widest text-foreground">WIKRAMA HOTEL</h2>
            <p class="text-[10px] uppercase tracking-[0.4em] text-accent mt-1">Bogor · Indonesia</p>
        </div>
        <div class="w-48 h-1 bg-secondary rounded-full overflow-hidden">
            <div data-loading-progress class="h-full bg-primary transition-all duration-300 ease-out" style="width: 0%"></div>
        </div>
        <span data-loading-label class="text-[10px] text-muted-foreground mt-2 font-mono">0% Loading...</span>
    </div>
    @include('components.site-header')
    @if (session('status'))
        <div class="fixed z-[60] top-24 left-1/2 -translate-x-1/2 max-w-xl w-[calc(100%-2rem)] px-5 py-3 bg-card border border-border shadow-[var(--shadow-soft)] text-sm text-center" role="status">
            {{ session('status') }}
        </div>
    @endif
    <main>
        @yield('content')
    </main>
    @include('components.site-footer')
    @stack('scripts')
</body>
</html>
