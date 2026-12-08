@extends('admin.layout')
@section('title', 'Tamu')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Data tamu</p><h1 class="font-serif text-4xl">Tamu</h1></div>
    <div class="bg-card border border-border p-5 overflow-x-auto">
        <table class="w-full text-sm text-left"><thead class="text-xs uppercase tracking-widest text-muted-foreground border-b border-border"><tr><th class="py-3 pr-4">Nama</th><th class="py-3 pr-4">Email</th><th class="py-3 pr-4">Telepon</th><th class="py-3">Reservasi</th></tr></thead><tbody>
            @forelse ($guests as $guest)
                <tr class="border-b border-border/70"><td class="py-3 pr-4">{{ $guest->name }}</td><td class="py-3 pr-4">{{ $guest->email }}</td><td class="py-3 pr-4">{{ $guest->phone }}</td><td class="py-3">{{ $guest->reservations_count }}</td></tr>
            @empty
                <tr><td class="py-6 text-muted-foreground" colspan="4">Belum ada tamu.</td></tr>
            @endforelse
        </tbody></table>
        <div class="mt-5">{{ $guests->links() }}</div>
    </div>
@endsection
