@extends(auth()->user()->isCafeStaff() ? 'cafe-manager.layout' : 'admin.layout')
@section('title', 'Kategori Menu')
@section('content')
    <div class="flex items-center justify-between mb-6"><div><p class="text-xs uppercase tracking-widest text-accent">Kafe</p><h1 class="font-serif text-4xl">Kategori Menu</h1></div><a href="{{ route($routePrefix.'.menu-categories.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Tambah kategori</a></div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left"><thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Nama</th><th class="py-3 pr-4">Slug</th><th class="py-3 pr-4">Jumlah menu</th><th class="py-3 pr-4">Status</th><th class="py-3">Aksi</th></tr></thead><tbody>
            @forelse ($categories as $category)
                <tr class="border-b border-border/70"><td class="py-3 pr-4 font-medium">{{ $category->name }}</td><td class="py-3 pr-4">{{ $category->slug }}</td><td class="py-3 pr-4">{{ $category->items_count }}</td><td class="py-3 pr-4">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td><td class="py-3"><div class="flex gap-3"><a class="text-primary underline" href="{{ route($routePrefix.'.menu-categories.edit', $category) }}">Ubah</a><form method="POST" action="{{ route($routePrefix.'.menu-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form></div></td></tr>
            @empty
                <tr><td class="py-6 text-muted-foreground" colspan="5">Belum ada kategori.</td></tr>
            @endforelse
        </tbody></table>
        <div class="mt-5">{{ $categories->links() }}</div>
    </div>
@endsection
