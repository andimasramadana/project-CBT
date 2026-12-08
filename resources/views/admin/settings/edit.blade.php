@extends('admin.layout')
@section('title', 'Pengaturan Hotel')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Konfigurasi</p><h1 class="font-serif text-4xl">Pengaturan Hotel</h1></div>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl bg-card border border-border p-6 space-y-5">
        @csrf @method('PUT')
        <div>
            <label for="hotel-name" class="block text-sm font-medium mb-2">Nama hotel</label>
            <input id="hotel-name" name="settings[name]" value="{{ old('settings.name', $settings['name']) }}" required maxlength="150" class="w-full border border-border bg-background px-3 py-2">
            @error('settings.name')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="address" class="block text-sm font-medium mb-2">Alamat</label>
            <textarea id="address" name="settings[address]" required maxlength="500" rows="3" class="w-full border border-border bg-background px-3 py-2">{{ old('settings.address', $settings['address']) }}</textarea>
            @error('settings.address')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium mb-2">Nomor telepon</label>
            <input id="phone" name="settings[phone]" value="{{ old('settings.phone', $settings['phone']) }}" required maxlength="40" class="w-full border border-border bg-background px-3 py-2">
            @error('settings.phone')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium mb-2">Email</label>
            <input id="email" type="email" name="settings[email]" value="{{ old('settings.email', $settings['email']) }}" required maxlength="150" class="w-full border border-border bg-background px-3 py-2">
            @error('settings.email')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="reception-hours" class="block text-sm font-medium mb-2">Jam resepsionis</label>
            <input id="reception-hours" name="settings[reception_hours]" value="{{ old('settings.reception_hours', $settings['reception_hours']) }}" required maxlength="150" class="w-full border border-border bg-background px-3 py-2">
            @error('settings.reception_hours')<p class="text-sm text-red-700 mt-1">{{ $message }}</p>@enderror
        </div>
        <button class="px-5 py-2 bg-primary text-primary-foreground">Simpan pengaturan</button>
    </form>
@endsection
