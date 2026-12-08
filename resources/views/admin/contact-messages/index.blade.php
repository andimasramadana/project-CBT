@extends('admin.layout')
@section('title', 'Pesan Kontak')
@section('content')
    <div class="mb-6"><p class="text-xs uppercase tracking-widest text-accent">Komunikasi</p><h1 class="font-serif text-4xl">Pesan Kontak</h1></div>
    <div class="space-y-4">
        @forelse ($messages as $message)
            <article class="bg-card border border-border p-5">
                <div class="flex flex-wrap justify-between gap-3"><div><h2 class="font-semibold">{{ $message->name }}</h2><a href="mailto:{{ $message->email }}" class="text-sm text-primary">{{ $message->email }}</a></div><div class="text-xs text-muted-foreground">{{ $message->created_at?->format('d M Y H:i') }} · {{ $message->read_at ? 'Dibaca' : 'Belum dibaca' }}</div></div>
                <p class="text-sm mt-4 whitespace-pre-line">{{ $message->message }}</p>
                <div class="flex gap-3 mt-4">
                    @if (! $message->read_at)<form method="POST" action="{{ route('admin.contact-messages.update', $message) }}">@csrf @method('PATCH')<button class="text-primary underline text-sm">Tandai dibaca</button></form>@endif
                    <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="text-red-700 underline text-sm">Hapus</button></form>
                </div>
            </article>
        @empty
            <div class="bg-card border border-border p-8 text-muted-foreground">Belum ada pesan masuk.</div>
        @endforelse
        {{ $messages->links() }}
    </div>
@endsection
