@extends(auth()->user()->isCafeStaff() ? 'cafe-manager.layout' : 'admin.layout')
@section('title', 'Menu Kafe')
@section('content')
    <div class="flex items-center justify-between mb-6"><div><p class="text-xs uppercase tracking-widest text-accent">Kafe</p><h1 class="font-serif text-4xl">Menu</h1></div><a href="{{ route($routePrefix.'.menu-items.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Tambah menu</a></div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left"><thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Menu</th><th class="py-3 pr-4">Kategori</th><th class="py-3 pr-4">Harga</th><th class="py-3 pr-4">Status</th><th class="py-3">Aksi</th></tr></thead><tbody>
            @forelse ($items as $item)
                <tr class="border-b border-border/70"><td class="py-3 pr-4 font-medium">{{ $item->name }}</td><td class="py-3 pr-4">{{ $item->category?->name }}</td><td class="py-3 pr-4">{{ Number::currency($item->price, 'IDR', 'id') }}</td><td class="py-3 pr-4">{{ $item->is_available ? 'Tersedia' : 'Nonaktif' }}</td><td class="py-3"><div class="flex gap-3"><a class="text-primary underline" href="{{ route($routePrefix.'.menu-items.edit', $item) }}">Ubah</a><form method="POST" action="{{ route($routePrefix.'.menu-items.destroy', $item) }}" onsubmit="return confirm('Hapus menu ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form></div></td></tr>
            @empty
                <tr><td class="py-6 text-muted-foreground" colspan="5">Belum ada menu.</td></tr>
            @endforelse
        </tbody></table>
        <div class="mt-5">{{ $items->links() }}</div>
    </div>
@endsection
