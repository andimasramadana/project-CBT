@extends('admin.layout')
@section('title', 'Fasilitas')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><p class="text-xs uppercase tracking-widest text-accent">Kamar</p><h1 class="font-serif text-4xl">Fasilitas</h1></div>
        <a href="{{ route('admin.amenities.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Tambah fasilitas</a>
    </div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border">
                <tr><th class="py-3 pr-4">Nama</th><th class="py-3 pr-4">Kategori</th><th class="py-3 pr-4">Ikon</th><th class="py-3 pr-4">Tipe kamar</th><th class="py-3">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($amenities as $amenity)
                    <tr class="border-b border-border/70">
                        <td class="py-3 pr-4 font-medium">{{ $amenity->name }}</td>
                        <td class="py-3 pr-4">{{ $amenity->category ?: '—' }}</td>
                        <td class="py-3 pr-4">{{ $amenity->icon ?: '—' }}</td>
                        <td class="py-3 pr-4">{{ $amenity->room_types_count }}</td>
                        <td class="py-3"><div class="flex gap-3">
                            <a class="text-primary underline" href="{{ route('admin.amenities.edit', $amenity) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}" onsubmit="return confirm('Hapus fasilitas dari katalog?')">
                                @csrf @method('DELETE')
                                <button class="text-red-700 underline">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="py-6 text-muted-foreground" colspan="5">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $amenities->links() }}</div>
    </div>
@endsection
