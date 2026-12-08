@extends('admin.layout')
@section('title', 'Tipe Kamar')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><p class="text-xs uppercase tracking-widest text-accent">Inventaris</p><h1 class="font-serif text-4xl">Tipe Kamar</h1></div>
        <a href="{{ route('admin.room-types.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Tambah tipe kamar</a>
    </div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Kamar</th><th class="py-3 pr-4">Harga</th><th class="py-3 pr-4">Unit</th><th class="py-3 pr-4">Status</th><th class="py-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($roomTypes as $roomType)
                    <tr class="border-b border-border/70">
                        <td class="py-3 pr-4"><div class="font-medium">{{ $roomType->name }}</div><div class="text-xs text-muted-foreground">{{ $roomType->type }}</div></td>
                        <td class="py-3 pr-4">{{ Number::currency($roomType->price, 'IDR', 'id') }}</td>
                        <td class="py-3 pr-4">{{ $roomType->rooms_count }}</td>
                        <td class="py-3 pr-4">{{ $roomType->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-3"><div class="flex gap-3"><a class="text-primary underline" href="{{ route('admin.room-types.edit', $roomType) }}">Ubah</a><form method="POST" action="{{ route('admin.room-types.destroy', $roomType) }}" onsubmit="return confirm('Hapus tipe kamar ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td class="py-6 text-muted-foreground" colspan="5">Belum ada tipe kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $roomTypes->links() }}</div>
    </div>
@endsection
