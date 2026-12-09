@extends('layouts.app')

@section('title', 'Pesan Kamar — Wikrama Hotel Bogor')
@section('description', 'Reservasi kamar di Wikrama Hotel Bogor — proses cepat dan konfirmasi instan.')

@section('content')
    <section class="pt-32 pb-12 bg-secondary/40">
        <div class="max-w-5xl mx-auto px-6"><h1 class="font-serif text-5xl">Pesan Kamar</h1></div>
    </section>
    <section class="py-16 bg-background flex-1">
        <form data-booking-form method="POST" action="{{ route('booking.store') }}" class="max-w-5xl mx-auto px-6 grid md:grid-cols-[1fr_360px] gap-10">
            @csrf
            <div class="space-y-10">
                <div>
                    <h2 class="font-serif text-2xl mb-4">Pilih Kamar</h2>
                    @error('room_type_id')<p class="text-sm text-red-700 mb-3">{{ $message }}</p>@enderror
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach ($rooms as $room)
                            <label class="flex flex-col text-left border rounded-sm overflow-hidden transition-all group cursor-pointer has-[:checked]:border-primary has-[:checked]:ring-1 has-[:checked]:ring-primary has-[:checked]:shadow-md border-border hover:border-primary/50 hover:shadow-sm">
                                <input class="sr-only" type="radio" name="room_type_id" value="{{ $room->id }}" data-room-option data-room-name="{{ $room->name }}" data-room-price="{{ $room->price }}" @checked((string) old('room_type_id', $selectedRoomId) === (string) $room->id) required>
                                <div class="h-40 w-full overflow-hidden relative bg-muted">
                                    <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-2 right-2 bg-primary text-primary-foreground text-[10px] font-bold px-2 py-1 rounded-sm flex items-center gap-1"><x-icon name="check" class="w-3 h-3" /> DIPILIH</span>
                                </div>
                                <div class="p-5 flex-1 flex flex-col bg-card">
                                    <div class="font-serif text-xl mb-3">{{ $room->name }}</div>
                                    <div class="space-y-2 mb-4">
                                        <div class="flex gap-2.5 items-start">
                                            <x-icon name="bed" class="w-4 h-4 text-muted-foreground shrink-0 mt-0.5" />
                                            <div><div class="text-sm font-medium">{{ $room->bed }}</div><div class="text-[11px] text-muted-foreground leading-snug mt-0.5">{{ $room->size }} m² · Maks. {{ $room->capacity }} tamu</div></div>
                                        </div>
                                        <div class="flex gap-2.5 items-center"><x-icon name="users" class="w-4 h-4 text-muted-foreground shrink-0" /><div class="text-sm font-medium">Maksimal {{ $room->capacity }} Orang</div></div>
                                    </div>
                                    <div class="mt-auto pt-4 border-t border-border">
                                        <div class="font-serif text-lg text-primary">{{ Number::currency($room->price, 'IDR', 'id') }} <span class="text-xs text-muted-foreground font-sans font-normal">/ malam</span></div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl mb-4">Waktu &amp; Tamu</h2>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <label class="block">
                            <span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1 block">Check-in</span>
                            <input name="check_in" required type="date" min="{{ now()->toDateString() }}" value="{{ old('check_in', now()->toDateString()) }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">
                            @error('check_in')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1 block">Check-out</span>
                            <input name="check_out" required type="date" min="{{ now()->addDay()->toDateString() }}" value="{{ old('check_out', now()->addDay()->toDateString()) }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">
                            @error('check_out')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="block">
                            <span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1 block">Jumlah tamu</span>
                            <select name="guest_count" required class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">
                                @foreach (range(1, 4) as $count)
                                    <option value="{{ $count }}" @selected((int) old('guest_count', 2) === $count)>{{ $count }} tamu</option>
                                @endforeach
                            </select>
                            @error('guest_count')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <label class="block"><span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1.5 block">Jam Check-in (Estimasi)</span><input name="checkin_time" type="time" value="{{ old('checkin_time', '14:00') }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm"></label>
                        <label class="block"><span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1.5 block">Jam Check-out</span><input name="checkout_time" type="time" value="{{ old('checkout_time', '12:00') }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm"></label>
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl mb-4">Informasi Tamu</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <label class="block"><span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1.5 block">Nama Lengkap</span><input name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">@error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block"><span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1.5 block">Email</span><input name="email" required type="email" value="{{ old('email') }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">@error('email')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="block"><span class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1.5 block">Nomor Telepon</span><input name="phone" required value="{{ old('phone') }}" class="w-full px-4 py-3 bg-background border border-border rounded-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm">@error('phone')<span class="text-xs text-red-700">{{ $message }}</span>@enderror</label>
                    </div>
                </div>

                <div>
                    <h2 class="font-serif text-2xl mb-4">Metode Pembayaran</h2>
                    @error('payment_method')<p class="text-sm text-red-700 mb-3">{{ $message }}</p>@enderror
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <button data-payment-tab="transfer" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-primary text-primary-foreground border-primary"><x-icon name="landmark" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">Bank</span></button>
                        <button data-payment-tab="ewallet" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-card hover:border-primary/50 border-border text-muted-foreground"><x-icon name="wallet" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">E-Wallet</span></button>
                        <button data-payment-tab="card" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-card hover:border-primary/50 border-border text-muted-foreground"><x-icon name="credit-card" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">Kartu</span></button>
                    </div>
                    <div data-payment-methods="transfer" class="p-4 border border-dashed border-border rounded-sm grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach (['bri' => ['Bank BRI', 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_2020.svg'], 'bca' => ['Bank BCA', 'https://www.bca.co.id/-/media/Feature/Card/List-Card/Tentang-BCA/Brand-Assets/Logo-BCA/Logo-BCA_Biru.png'], 'mandiri' => ['Bank Mandiri', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/960px-Bank_Mandiri_logo_2016.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail'], 'bni' => ['Bank BNI', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f0/Bank_Negara_Indonesia_logo_%282004%29.svg/960px-Bank_Negara_Indonesia_logo_%282004%29.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail']] as $method => [$label, $logo])
                            <label class="cursor-pointer p-3 border rounded-sm flex flex-col items-center gap-2 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary bg-card border-border">
                                <input class="sr-only" type="radio" name="payment_method" value="{{ $method }}" @checked(old('payment_method', 'bri') === $method)>
                                <img src="{{ $logo }}" alt="{{ $label }}" class="h-5 object-contain"><span class="text-[10px] font-bold uppercase">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div data-payment-methods="ewallet" class="hidden p-4 border border-dashed border-border rounded-sm grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach (['gopay' => ['GoPay', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b1/GoPay_logo.svg/1280px-GoPay_logo.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail&_=20260819070802'], 'dana' => ['DANA', 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg'], 'ovo' => ['OVO', 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg'], 'shopeepay' => ['ShopeePay', 'https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg']] as $method => [$label, $logo])
                            <label class="cursor-pointer p-3 border rounded-sm flex flex-col items-center justify-center gap-2 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary bg-card border-border min-h-20"><input class="sr-only" type="radio" name="payment_method" value="{{ $method }}" @checked(old('payment_method') === $method)><img src="{{ $logo }}" alt="Logo {{ $label }}" loading="lazy" class="h-7 max-w-full object-contain"><span class="text-[10px] font-bold uppercase">{{ $label }}</span></label>
                        @endforeach
                    </div>
                    <div data-payment-methods="card" class="hidden p-4 border border-dashed border-border rounded-sm grid grid-cols-2 gap-3">
                        <label class="cursor-pointer p-3 border rounded-sm flex flex-col items-center justify-center gap-2 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:ring-1 has-[:checked]:ring-primary bg-card border-border min-h-20"><input class="sr-only" type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card')><div class="flex items-center gap-2"><img src="https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5c/Visa_Inc._logo_%282021%E2%80%93present%29.svg/960px-Visa_Inc._logo_%282021%E2%80%93present%29.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail " alt="Visa" loading="lazy" class="h-5 max-w-16 object-contain"><img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" loading="lazy" class="h-6 max-w-10 object-contain"></div><span class="text-[10px] font-bold uppercase">Kartu Kredit</span></label>
                    </div>
                    <p class="text-xs text-muted-foreground mt-3">Pembayaran diproses aman melalui Midtrans. Anda akan diarahkan ke jendela pembayaran setelah mengonfirmasi reservasi.</p>
                </div>
            </div>

            <aside class="md:sticky md:top-24 self-start bg-card border border-border p-6 rounded-sm space-y-4 shadow-[var(--shadow-soft)]">
                <div data-summary-room class="font-serif text-xl border-b border-border pb-4">{{ $rooms->firstWhere('id', old('room_type_id', $selectedRoomId))?->name ?? $rooms->first()?->name }}</div>
                <div class="text-sm space-y-2 text-foreground/80">
                    <div class="flex justify-between"><span>Durasi</span><span data-summary-nights>1 Malam</span></div>
                    <div class="flex justify-between"><span>Tamu</span><span data-summary-guests>{{ old('guest_count', 2) }} Orang</span></div>
                    <div class="flex justify-between"><span>Check-in</span><span>{{ old('checkin_time', '14:00') }}</span></div>
                    <div class="flex justify-between font-bold text-primary mt-2 pt-2 border-t border-border"><span>Total</span><span data-summary-total>{{ Number::currency($rooms->firstWhere('id', old('room_type_id', $selectedRoomId))?->price ?? $rooms->first()?->price ?? 0, 'IDR', 'id') }}</span></div>
                </div>
                <button type="submit" class="w-full py-3 bg-primary text-primary-foreground rounded-sm font-bold hover:bg-primary/90 transition-colors mt-2">Konfirmasi &amp; Bayar</button>
                <p class="text-[10px] text-center text-muted-foreground uppercase tracking-widest italic">Pembayaran aman via Midtrans</p>
            </aside>
        </form>
    </section>
@endsection
