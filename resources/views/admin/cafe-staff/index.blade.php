@extends('admin.layout')
@section('title', 'Akun Penjaga Kafe')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><p class="text-xs uppercase tracking-widest text-accent">Pengguna</p><h1 class="font-serif text-4xl">Akun Penjaga Kafe</h1></div>
        <a href="{{ route('admin.cafe-staff.create') }}" class="px-4 py-2 bg-primary text-primary-foreground text-sm">Buat akun</a>
    </div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border">
                <tr><th class="py-3 pr-4">Nama</th><th class="py-3 pr-4">Email</th><th class="py-3 pr-4">Dibuat</th><th class="py-3">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($staff as $cafeStaff)
                    <tr class="border-b border-border/70">
                        <td class="py-3 pr-4 font-medium">{{ $cafeStaff->name }}</td>
                        <td class="py-3 pr-4">{{ $cafeStaff->email }}</td>
                        <td class="py-3 pr-4">{{ $cafeStaff->created_at?->format('d M Y') }}</td>
                        <td class="py-3"><div class="flex gap-3">
                            <a class="text-primary underline" href="{{ route('admin.cafe-staff.edit', $cafeStaff) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.cafe-staff.destroy', $cafeStaff) }}" onsubmit="return confirm('Hapus akun penjaga kafe ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-700 underline">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="py-6 text-muted-foreground" colspan="4">Belum ada akun penjaga kafe.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $staff->links() }}</div>
    </div>
@endsection
