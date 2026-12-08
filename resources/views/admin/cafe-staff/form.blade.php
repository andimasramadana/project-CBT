@extends('admin.layout')
@section('title', $cafeStaff->exists ? 'Ubah Akun Kafe' : 'Buat Akun Kafe')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Pengguna</p><h1 class="font-serif text-4xl">{{ $cafeStaff->exists ? 'Ubah Akun Penjaga Kafe' : 'Buat Akun Penjaga Kafe' }}</h1></div>
    <form method="POST" action="{{ $cafeStaff->exists ? route('admin.cafe-staff.update', $cafeStaff) : route('admin.cafe-staff.store') }}" class="max-w-2xl bg-card border border-border p-6 space-y-5">
        @csrf
        @if ($cafeStaff->exists) @method('PUT') @endif
        <div>
            <label for="name" class="block text-sm font-medium mb-2">Nama</label>
            <input id="name" name="name" value="{{ old('name', $cafeStaff->name) }}" required maxlength="255" class="w-full border border-border bg-background px-3 py-2">
            @error('name')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium mb-2">Email masuk</label>
            <input id="email" type="email" name="email" value="{{ old('email', $cafeStaff->email) }}" required maxlength="255" class="w-full border border-border bg-background px-3 py-2">
            @error('email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-2">Kata sandi {{ $cafeStaff->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input id="password" type="password" name="password" {{ $cafeStaff->exists ? '' : 'required' }} minlength="8" autocomplete="new-password" class="w-full border border-border bg-background px-3 py-2">
            @error('password')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-2">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" {{ $cafeStaff->exists ? '' : 'required' }} minlength="8" autocomplete="new-password" class="w-full border border-border bg-background px-3 py-2">
        </div>
        <div class="flex gap-3">
            <button class="px-5 py-2 bg-primary text-primary-foreground">Simpan</button>
            <a href="{{ route('admin.cafe-staff.index') }}" class="px-5 py-2 border border-border">Batal</a>
        </div>
    </form>
@endsection
