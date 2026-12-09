@extends('layouts.app')

@section('title', $room->name.' — Wikrama Hotel Bogor')
@section('description', $room->description)

@section('content')
    <section class="pt-24">
        <div class="aspect-[21/9] md:aspect-[21/8] overflow-hidden">
            <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
        </div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-[1fr_360px] gap-12">
            <div>
                <a href="{{ route('home') }}" class="text-sm text-muted-foreground hover:text-primary">← Kembali ke Beranda</a>
                <div class="text-[10px] uppercase tracking-widest text-accent mt-6 mb-2">{{ $room->type }}</div>
                <h1 class="font-serif text-5xl mb-4">{{ $room->name }}</h1>
                <div class="flex flex-wrap gap-6 text-sm text-foreground/80 mb-8">
                    <span class="flex items-center gap-2"><x-icon name="bed" class="w-4 h-4 text-primary" />{{ $room->bed }}</span>
                    <span class="flex items-center gap-2"><x-icon name="maximize" class="w-4 h-4 text-primary" />{{ $room->size }} m²</span>
                    <span class="flex items-center gap-2"><x-icon name="users" class="w-4 h-4 text-primary" />{{ $room->capacity }} tamu</span>
                </div>
                <p class="text-muted-foreground leading-relaxed text-lg mb-10">{{ $room->description }}</p>
                <h2 class="font-serif text-2xl mb-4">Fasilitas Kamar</h2>
                <ul class="grid grid-cols-2 gap-3 mb-10">
                    @foreach ($room->amenities as $amenity)
                        <li class="flex items-center gap-2 text-sm"><x-icon name="check" class="w-4 h-4 text-primary" />{{ $amenity->name }}</li>
                    @endforeach
                </ul>
                <h2 class="font-serif text-2xl mb-4">Kebijakan</h2>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li>Check-in mulai pukul 14:00, Check-out maksimal pukul 12:00.</li>
                    <li>Pembatalan gratis hingga 24 jam sebelum check-in.</li>
                    <li>Anak di bawah 6 tahun gratis menginap bersama orang tua.</li>
                </ul>

                <section class="mt-12 border-t border-border pt-8">
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary">Pengalaman Tamu</p>
                            <h2 class="mt-1 font-serif text-3xl">Rating &amp; Ulasan</h2>
                        </div>
                        <div class="text-right">
                            <p class="font-serif text-3xl text-primary">{{ number_format((float) $room->rating_score, 1) }}<span class="text-base text-muted-foreground">/10</span></p>
                            <p class="text-xs text-muted-foreground">{{ $room->reviews }} ulasan disetujui</p>
                        </div>
                    </div>

                    @auth
                        @if (auth()->user()->isGuest())
                            @if ($reviewableReservations->isNotEmpty())
                                <form method="POST" action="{{ route('rooms.reviews.store', $room) }}" class="mb-8 rounded-sm border border-border bg-card p-5 md:p-6">
                                    @csrf
                                    <h3 class="font-serif text-xl">Bagikan pengalaman menginap Anda</h3>
                                    <p class="mt-1 text-sm text-muted-foreground">Ulasan dapat dikirim setelah booking selesai dan akan ditampilkan setelah disetujui admin.</p>
                                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                        <label class="block text-xs font-semibold uppercase tracking-wider text-muted-foreground">Booking selesai
                                            <select name="reservation_id" required class="mt-1.5 w-full rounded-sm border border-border bg-background p-3 text-sm font-normal text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                                                <option value="">Pilih booking</option>
                                                @foreach ($reviewableReservations as $reservation)
                                                    <option value="{{ $reservation->id }}" @selected((string) old('reservation_id') === (string) $reservation->id)>
                                                        {{ $reservation->booking_code }} · {{ $reservation->check_in->format('d M Y') }} – {{ $reservation->check_out->format('d M Y') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('reservation_id')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
                                        </label>
                                        <label class="block text-xs font-semibold uppercase tracking-wider text-muted-foreground">Rating
                                            <select name="rating" required class="mt-1.5 w-full rounded-sm border border-border bg-background p-3 text-sm font-normal text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                                                <option value="">Pilih rating</option>
                                                @foreach (range(5, 1) as $rating)
                                                    <option value="{{ $rating }}" @selected((string) old('rating') === (string) $rating)>{{ $rating }} dari 5 bintang</option>
                                                @endforeach
                                            </select>
                                            @error('rating')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
                                        </label>
                                    </div>
                                    <label class="mt-4 block text-xs font-semibold uppercase tracking-wider text-muted-foreground">Ulasan
                                        <textarea name="comment" required minlength="5" maxlength="1500" rows="4" class="mt-1.5 w-full rounded-sm border border-border bg-background p-3 text-sm font-normal text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Ceritakan pengalaman Anda selama menginap...">{{ old('comment') }}</textarea>
                                        @error('comment')<span class="mt-1 block text-xs text-red-700">{{ $message }}</span>@enderror
                                    </label>
                                    <button type="submit" class="mt-4 rounded-sm bg-primary px-5 py-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90">Kirim Ulasan</button>
                                </form>
                            @else
                                <div class="mb-8 rounded-sm border border-border bg-secondary/30 p-4 text-sm text-muted-foreground">Form ulasan akan tersedia setelah Anda menyelesaikan booking kamar ini.</div>
                            @endif
                        @endif
                    @else
                        <div class="mb-8 rounded-sm border border-border bg-secondary/30 p-4 text-sm text-muted-foreground">
                            <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a> ke akun tamu untuk mengirim ulasan setelah booking selesai.
                        </div>
                    @endauth

                    <div class="space-y-4">
                        @forelse ($reviews as $review)
                            <article class="rounded-sm border border-border bg-card p-5">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold">{{ $review->guest?->name ?? 'Tamu' }}</h3>
                                        <div class="mt-1 flex items-center gap-1" aria-label="Rating {{ $review->rating }} dari 5">
                                            @foreach (range(1, 5) as $star)
                                                <x-icon name="star" class="h-4 w-4 {{ $star <= $review->rating ? 'fill-yellow-400 text-yellow-400' : 'text-muted-foreground/30' }}" />
                                            @endforeach
                                        </div>
                                    </div>
                                    <time class="text-xs text-muted-foreground">{{ $review->created_at?->format('d M Y') }}</time>
                                </div>
                                <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-foreground/80">{{ $review->comment }}</p>
                            </article>
                        @empty
                            <div class="rounded-sm border border-dashed border-border p-6 text-center text-sm text-muted-foreground">Belum ada ulasan untuk tipe kamar ini.</div>
                        @endforelse
                    </div>
                </section>
            </div>
            <aside class="md:sticky md:top-24 self-start bg-card border border-border rounded-sm p-6 shadow-[var(--shadow-soft)]">
                <div class="text-sm text-muted-foreground">Mulai dari</div>
                <div class="font-serif text-4xl text-primary mt-1">{{ Number::currency($room->price, 'IDR', 'id') }}</div>
                <div class="text-xs text-muted-foreground mb-6">per malam, sudah termasuk pajak</div>
                <a href="{{ route('booking.create', ['room' => $room->id]) }}" class="block text-center w-full px-6 py-3 bg-primary text-primary-foreground rounded-sm hover:bg-primary/90">Pesan Kamar Ini</a>
                <div class="text-xs text-muted-foreground text-center mt-4">Konfirmasi instan · Tanpa biaya tersembunyi</div>
            </aside>
        </div>
    </section>
@endsection
