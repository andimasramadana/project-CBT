@extends('admin.layout')
@section('title', $room->exists ? 'Ubah Unit' : 'Tambah Unit')
@section('content')
    @php($editing = $room->exists)
    <h1 class="font-serif text-4xl mb-6">{{ $editing ? 'Ubah Unit Kamar' : 'Tambah Unit Kamar' }}</h1>
    <form method="POST" action="{{ $editing ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" class="max-w-2xl bg-card border border-border p-6 space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <label class="block text-sm">Tipe kamar<select name="room_type_id" required class="input mt-1">@foreach ($roomTypes as $roomType)<option value="{{ $roomType->id }}" @selected((int) old('room_type_id', $room->room_type_id) === $roomType->id)>{{ $roomType->name }}</option>@endforeach</select></label>
        <label class="block text-sm">Nomor kamar<input name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="input mt-1"></label>
        <label class="block text-sm">Status<select name="status" required class="input mt-1"><option value="available" @selected(old('status', $room->status) === 'available')>Tersedia</option><option value="maintenance" @selected(old('status', $room->status) === 'maintenance')>Pemeliharaan</option></select></label>
        <div class="flex gap-3"><button class="px-5 py-3 bg-primary text-primary-foreground">Simpan</button><a href="{{ route('admin.rooms.index') }}" class="px-5 py-3 border border-border">Kembali</a></div>
    </form>
@endsection
