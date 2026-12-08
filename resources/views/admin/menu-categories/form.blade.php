@extends(auth()->user()->isCafeStaff() ? 'cafe-manager.layout' : 'admin.layout')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('content')
    @php($editing = $category->exists)
    <h1 class="font-serif text-4xl mb-6">{{ $editing ? 'Ubah Kategori Menu' : 'Tambah Kategori Menu' }}</h1>
    <form method="POST" action="{{ $editing ? route($routePrefix.'.menu-categories.update', $category) : route($routePrefix.'.menu-categories.store') }}" class="max-w-2xl bg-card border border-border p-6 space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <label class="block text-sm">Nama<input name="name" value="{{ old('name', $category->name) }}" required class="input mt-1"></label>
        <label class="block text-sm">Slug<input name="slug" value="{{ old('slug', $category->slug) }}" class="input mt-1" placeholder="Otomatis dari nama"></label>
        <label class="block text-sm">Urutan<input name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required class="input mt-1"></label>
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Aktif</label>
        <div class="flex gap-3"><button class="px-5 py-3 bg-primary text-primary-foreground">Simpan</button><a href="{{ route($routePrefix.'.menu-categories.index') }}" class="px-5 py-3 border border-border">Kembali</a></div>
    </form>
@endsection
