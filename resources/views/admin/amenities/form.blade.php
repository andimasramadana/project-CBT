@extends('admin.layout')
@section('title', $amenity->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Kamar</p><h1 class="font-serif text-4xl">{{ $amenity->exists ? 'Ubah Fasilitas' : 'Tambah Fasilitas' }}</h1></div>
    <form method="POST" action="{{ $amenity->exists ? route('admin.amenities.update', $amenity) : route('admin.amenities.store') }}" class="max-w-2xl bg-card border border-border p-6 space-y-5">
        @csrf
        @if ($amenity->exists) @method('PUT') @endif
        <div>
            <label for="name" class="block text-sm font-medium mb-2">Nama fasilitas</label>
            <input id="name" name="name" value="{{ old('name', $amenity->name) }}" required maxlength="120" class="w-full border border-border bg-background px-3 py-2">
            @error('name')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="block text-sm font-medium mb-2">Kategori</label>
            <input id="category" name="category" value="{{ old('category', $amenity->category) }}" maxlength="80" class="w-full border border-border bg-background px-3 py-2">
            @error('category')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="block text-sm font-medium mb-2">Nama ikon (opsional)</label>
            <input id="icon" name="icon" value="{{ old('icon', $amenity->icon) }}" maxlength="80" class="w-full border border-border bg-background px-3 py-2">
            @error('icon')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3">
            <button class="px-5 py-2 bg-primary text-primary-foreground">Simpan</button>
            <a href="{{ route('admin.amenities.index') }}" class="px-5 py-2 border border-border">Batal</a>
        </div>
    </form>
@endsection
