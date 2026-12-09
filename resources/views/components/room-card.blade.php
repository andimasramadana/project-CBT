@props(['room'])

@php($isFavorite = in_array($room->id, array_map('intval', session('favorites', [])), true))

<article class="group flex flex-col bg-card rounded-lg overflow-hidden border border-border shadow-sm hover:shadow-md transition-all relative">
    <div class="aspect-[4/3] overflow-hidden relative">
        <a href="{{ route('rooms.show', $room) }}" aria-label="Lihat {{ $room->name }}">
            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </a>
        <form method="POST" action="{{ route($isFavorite ? 'favorites.destroy' : 'favorites.store', $room) }}" class="absolute top-3 right-3 z-10">
            @csrf
            @if ($isFavorite)
                @method('DELETE')
            @endif
            <button type="submit" class="p-2 bg-white rounded-full transition-colors shadow-sm" aria-label="{{ $isFavorite ? 'Hapus favorit' : 'Simpan favorit' }}">
                <x-icon name="heart" class="w-5 h-5 transition-colors {{ $isFavorite ? 'fill-red-500 text-red-500' : 'text-muted-foreground hover:text-red-500' }}" />
            </button>
        </form>
    </div>
    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center gap-2 mb-1.5">
            <span class="text-xs text-muted-foreground">{{ $room->type }}</span>
            <div class="flex gap-0.5" aria-label="Rating {{ number_format((float) $room->rating_score, 1) }} dari 10">
                @for ($star = 1; $star <= 5; $star++)
                    <x-icon name="star" class="w-3 h-3 {{ $star <= (int) ceil((float) $room->rating_score / 2) ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground/30' }}" />
                @endfor
            </div>
            <span class="bg-[#003b95] text-white text-[9px] font-bold px-1.5 py-0.5 rounded-sm uppercase tracking-wider ml-1">Genius</span>
        </div>
        <a href="{{ route('rooms.show', $room) }}" class="font-bold text-lg leading-tight mb-1 group-hover:text-primary transition-colors">{{ $room->name }}</a>
        <div class="text-xs text-muted-foreground mb-3">Bogor, Indonesia</div>
        <div class="flex items-center gap-2 mb-3">
            <div class="bg-[#003b95] text-white font-bold p-1.5 rounded-sm rounded-tl-md rounded-br-md text-sm flex items-center justify-center min-w-[32px]">{{ number_format((float) $room->rating_score, 1) }}</div>
            <div class="flex flex-col">
                <span class="text-xs font-bold leading-none">{{ $room->rating_word }}</span>
                <span class="text-[10px] text-muted-foreground mt-0.5">{{ number_format($room->reviews) }} ulasan</span>
            </div>
        </div>
        <div class="flex items-center gap-1.5 text-xs text-muted-foreground mb-6">
            <x-icon name="map-pin" class="w-3.5 h-3.5" />
            <span>{{ $room->distance }}</span>
        </div>
        <div class="mt-auto flex flex-col items-end text-right border-t border-border pt-4">
            <div class="text-[10px] text-muted-foreground mb-0.5">Mulai dari</div>
            <div class="flex items-center gap-2">
                @if ($room->original_price)
                    <span class="line-through text-red-500/80 text-xs font-medium">{{ Number::currency($room->original_price, 'IDR', 'id') }}</span>
                @endif
                <span class="text-xl font-bold text-foreground">{{ Number::currency($room->price, 'IDR', 'id') }}</span>
            </div>
        </div>
    </div>
</article>
