@extends('admin.layout')
@section('title', $roomType->exists ? 'Ubah Tipe Kamar' : 'Tambah Tipe Kamar')
@section('content')
    @php($editing = $roomType->exists)
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Inventaris</p><h1 class="font-serif text-4xl">{{ $editing ? 'Ubah Tipe Kamar' : 'Tambah Tipe Kamar' }}</h1></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.room-types.update', $roomType) : route('admin.room-types.store') }}" class="bg-card border border-border p-6 grid md:grid-cols-2 gap-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <label class="text-sm">Nama<input name="name" value="{{ old('name', $roomType->name) }}" required class="input mt-1"></label>
        <label class="text-sm">Tipe<input name="type" value="{{ old('type', $roomType->type) }}" required class="input mt-1"></label>
        <label class="text-sm">Tempat tidur<input name="bed" value="{{ old('bed', $roomType->bed) }}" required class="input mt-1"></label>
        <label class="text-sm">Harga per malam<input name="price" type="number" min="0" step="1" value="{{ old('price', $roomType->price) }}" required class="input mt-1"></label>
        <label class="text-sm">Harga normal (diskon coret)<input name="original_price" type="number" min="0" step="1" value="{{ old('original_price', $roomType->original_price) }}" class="input mt-1"></label>
        <label class="text-sm">Kapasitas<input name="capacity" type="number" min="1" max="16" value="{{ old('capacity', $roomType->capacity ?? 2) }}" required class="input mt-1"></label>
        <label class="text-sm">Luas (m²)<input name="size" type="number" min="1" value="{{ old('size', $roomType->size) }}" required class="input mt-1"></label>
        @php($selectedRatingStars = (int) ceil((float) old('rating_stars', ($roomType->rating_score ?? 0) / 2)))
        <label class="text-sm">Rating bintang
            <select name="rating_stars" required class="input mt-1">
                <option value="0" @selected($selectedRatingStars === 0)>Belum ada rating</option>
                @foreach (range(1, 5) as $starCount)
                    <option value="{{ $starCount }}" @selected($selectedRatingStars === $starCount)>{{ $starCount }} bintang</option>
                @endforeach
            </select>
            @error('rating_stars')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
        </label>
        <label class="text-sm">Label rating<input name="rating_word" value="{{ old('rating_word', $roomType->rating_word) }}" required class="input mt-1"></label>
        <label class="text-sm">Jumlah ulasan<input name="reviews" type="number" min="0" value="{{ old('reviews', $roomType->reviews ?? 0) }}" required class="input mt-1"></label>
        <label class="text-sm">Jarak dari pusat kota<input name="distance" value="{{ old('distance', $roomType->distance) }}" required class="input mt-1"></label>
        <label class="text-sm md:col-span-2">Deskripsi<textarea name="description" rows="3" required class="input mt-1">{{ old('description', $roomType->description) }}</textarea></label>
        <label class="text-sm md:col-span-2">URL gambar (jika tidak mengunggah)<input name="image_url" type="url" value="{{ old('image_url', filter_var($roomType->image, FILTER_VALIDATE_URL) ? $roomType->image : '') }}" class="input mt-1"></label>
        <label class="text-sm md:col-span-2">Unggah foto kamar<input name="image_file" type="file" accept="image/*" class="input mt-1"></label>
        @if ($roomType->image)
            <div class="md:col-span-2"><img src="{{ filter_var($roomType->image, FILTER_VALIDATE_URL) ? $roomType->image : asset('storage/'.$roomType->image) }}" alt="" class="h-32 object-cover"></div>
        @endif
        <div class="flex gap-5 items-center text-sm">
            <label><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $roomType->is_featured ?? true))> Unggulan</label>
            <label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $roomType->is_active ?? true))> Aktif</label>
        </div>
        <fieldset class="md:col-span-2">
            <legend class="text-sm mb-2">Fasilitas kamar</legend>
            <div class="grid sm:grid-cols-3 gap-2">
                @foreach ($amenities as $amenity)
                    <label class="text-sm flex items-center gap-2"><input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" @checked(in_array($amenity->id, old('amenities', $roomType->amenities->modelKeys() ?? [])))>{{ $amenity->name }}</label>
                @endforeach
            </div>
        </fieldset>
        <div class="md:col-span-2 flex gap-3"><button class="px-5 py-3 bg-primary text-primary-foreground">{{ $editing ? 'Simpan perubahan' : 'Buat tipe kamar' }}</button><a href="{{ route('admin.room-types.index') }}" class="px-5 py-3 border border-border">Kembali</a></div>
    </form>
@endsection
