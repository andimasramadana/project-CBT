@extends(auth()->user()->isCafeStaff() ? 'cafe-manager.layout' : 'admin.layout')
@section('title', $item->exists ? 'Ubah Menu' : 'Tambah Menu')
@section('content')
    @php($editing = $item->exists)
    <h1 class="font-serif text-4xl mb-6">{{ $editing ? 'Ubah Menu' : 'Tambah Menu' }}</h1>
    <form method="POST" action="{{ $editing ? route($routePrefix.'.menu-items.update', $item) : route($routePrefix.'.menu-items.store') }}" class="max-w-2xl bg-card border border-border p-6 space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <label class="block text-sm">Nama<input name="name" value="{{ old('name', $item->name) }}" required class="input mt-1"></label>
        <label class="block text-sm">Kategori<select name="menu_category_id" required class="input mt-1">@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) old('menu_category_id', $item->menu_category_id) === $category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label class="block text-sm">Harga<input name="price" type="number" min="0" step="1" value="{{ old('price', $item->price) }}" required class="input mt-1"></label>
        <label class="block text-sm">Deskripsi<textarea name="description" rows="3" class="input mt-1">{{ old('description', $item->description) }}</textarea></label>
        <label class="block text-sm">URL gambar<input name="image_url" type="url" value="{{ old('image_url', $item->image) }}" class="input mt-1"></label>
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_available" value="0"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $item->is_available ?? true))> Tersedia untuk dipesan</label>
        <div class="flex gap-3"><button class="px-5 py-3 bg-primary text-primary-foreground">Simpan</button><a href="{{ route($routePrefix.'.menu-items.index') }}" class="px-5 py-3 border border-border">Kembali</a></div>
    </form>
@endsection
