@extends('admin.layout')
@section('title', 'Unit Kamar')
@section('content')
    <div class="flex items-center justify-between mb-6"><div><p class="text-xs uppercase tracking-widest text-accent">Inventaris</p><h1 class="font-serif text-4xl">Unit Kamar</h1></div><a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Tambah unit</a></div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left"><thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Nomor</th><th class="py-3 pr-4">Tipe kamar</th><th class="py-3 pr-4">Status</th><th class="py-3">Aksi</th></tr></thead><tbody>
            @forelse ($rooms as $room)
                <tr class="border-b border-border/70"><td class="py-3 pr-4 font-medium">{{ $room->room_number }}</td><td class="py-3 pr-4">{{ $room->roomType?->name }}</td><td class="py-3 pr-4">{{ ucfirst($room->status) }}</td><td class="py-3"><div class="flex gap-3"><a class="text-primary underline" href="{{ route('admin.rooms.edit', $room) }}">Ubah</a><form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus unit kamar ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form></div></td></tr>
            @empty
                <tr><td class="py-6 text-muted-foreground" colspan="4">Belum ada unit kamar.</td></tr>
            @endforelse
        </tbody></table>
        <div class="mt-5">{{ $rooms->links() }}</div>
    </div>
@endsection
