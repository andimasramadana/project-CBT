@props(['name', 'class' => 'w-5 h-5'])

<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ $class }}" aria-hidden="true">
    @switch($name)
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('close')
            <path d="m18 6-12 12M6 6l12 12" />
            @break
        @case('heart')
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
            @break
        @case('coffee')
            <path d="M10 2v2M14 2v2M4 7h15v9a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V7Zm15 2h1a2 2 0 1 1 0 4h-1" />
            @break
        @case('star')
            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
            @break
        @case('map-pin')
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" />
            @break
        @case('bed')
            <path d="M2 4v16M2 8h15a5 5 0 0 1 5 5v7M2 17h20M6 8v9" />
            @break
        @case('maximize')
            <path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3" />
            @break
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.9M14 3.1a4 4 0 0 1 0 7.8" /><circle cx="10" cy="7" r="4" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 11h18" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />
            @break
        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.7L7.1 10.3a16 16 0 0 0 6 6l1.9-1.9a2 2 0 0 1 1.7-.6l3 .5a2 2 0 0 1 1.7 2.6Z" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" />
            @break
        @case('wifi')
            <path d="M5 12.5a11 11 0 0 1 14 0M8.5 16a5.5 5.5 0 0 1 7 0M2 9a16 16 0 0 1 20 0M12 20h.01" />
            @break
        @case('utensils')
            <path d="M7 2v8m4-8v8M7 6h4m-2 4v12m8-20v20m0-20a4 4 0 0 1 4 4v4h-4" />
            @break
        @case('waves')
            <path d="M2 6c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 12c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2M2 18c2.5 0 2.5 2 5 2s2.5-2 5-2 2.5 2 5 2 2.5-2 5-2" />
            @break
        @case('car')
            <path d="m5 17-1 3m15-3 1 3M5 17h14l2-7-2-5H5l-2 5 2 7Zm-2-7h18M7 17v2m10-2v2" /><circle cx="7.5" cy="13" r="1" /><circle cx="16.5" cy="13" r="1" />
            @break
        @case('shield-check')
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" /><path d="m9 12 2 2 4-4" />
            @break
        @case('heart-crack')
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l2.2-2.1-3.1-3.1 2-3-3-2 2.2-3.2" />
            @break
        @case('landmark')
            <path d="m3 10 9-7 9 7M4 10h16M5 10v9m4-9v9m6-9v9m4-9v9M3 21h18" />
            @break
        @case('wallet')
            <rect x="3" y="5" width="18" height="15" rx="2" /><path d="M3 9h18m-5 5h.01M7 5V3h12" />
            @break
        @case('credit-card')
            <rect x="2" y="5" width="20" height="14" rx="2" /><path d="M2 10h20" />
            @break
        @case('shopping-bag')
            <path d="M6 7h12l1 14H5L6 7Zm4 0a2 2 0 1 1 4 0" />
            @break
    @endswitch
</svg>
