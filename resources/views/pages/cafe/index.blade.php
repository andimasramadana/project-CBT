@extends('layouts.app')

@section('title', 'Wikrama Cafe — Wikrama Hotel Bogor')

@section('content')
    <section class="pt-32 pb-12 bg-secondary/40 px-6">
        <div class="max-w-5xl mx-auto"><h1 class="font-serif text-5xl">Wikrama Cafe</h1></div>
    </section>
    <section class="py-16 bg-background flex-1">
        <div class="max-w-5xl mx-auto px-6">
            @if ($orderReference)
                @php
                    $cafePaid = $activeOrder?->isPaid() ?? false;
                    $cafePaymentLabel = match ($activeOrder?->payment_status) {
                        'paid' => 'Lunas',
                        'expired' => 'Kedaluwarsa',
                        'rejected' => 'Ditolak',
                        'refunded' => 'Dikembalikan',
                        default => 'Menunggu Pembayaran',
                    };
                    $cafeStatusUrl = $activeOrder?->gateway_order_id
                        ? route('cafe.orders.status', ['cafeOrder' => $activeOrder, 'order_id' => $activeOrder->gateway_order_id])
                        : ($activeOrder ? route('cafe.orders.status', $activeOrder) : '');
                @endphp
                <div class="max-w-md mx-auto bg-card p-8 border text-center rounded-sm shadow-[var(--shadow-soft)] animate-in zoom-in" data-midtrans-container>
                    <x-icon name="check" class="w-16 h-16 text-primary mx-auto mb-4" />
                    <h2 class="font-serif text-3xl mb-2">{{ $cafePaid ? 'Pembayaran Berhasil' : 'Pesanan Diterima' }}</h2>
                    <p class="text-muted-foreground mt-2 mb-2">Referensi pesanan <span class="font-bold text-foreground">#{{ $orderReference }}</span></p>
                    @if ($activeOrder)
                        <p class="text-xs text-muted-foreground mb-4">
                            Kamar <span class="font-semibold text-foreground">{{ $activeOrder->room_number }}</span>
                            · Pembayaran: <span class="font-semibold {{ $cafePaid ? 'text-primary' : 'text-foreground' }}" data-payment-status>{{ $cafePaymentLabel }}</span>
                        </p>
                        <div class="bg-background border rounded-sm p-4 mb-5 text-left text-xs space-y-1.5">
                            @foreach ($activeOrder->items as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->quantity }} × {{ $item->item_name }}</span>
                                    <span>{{ Number::currency($item->subtotal, 'IDR', 'id') }}</span>
                                </div>
                            @endforeach
                            <div class="flex justify-between font-bold border-t border-border pt-2 text-sm">
                                <span>Total</span>
                                <span>{{ Number::currency($activeOrder->total_amount, 'IDR', 'id') }}</span>
                            </div>
                        </div>
                    @endif

                    @if (session('payment_error'))
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-xs text-red-800 rounded-sm" data-payment-feedback>{{ session('payment_error') }}</div>
                    @else
                        <div class="mb-4 p-3 bg-secondary/60 border border-border text-xs text-muted-foreground rounded-sm hidden" data-payment-feedback></div>
                    @endif

                    @if ($activeOrder && ! $cafePaid && $midtransEnabled)
                        <div class="space-y-3 mb-4">
                            <button
                                type="button"
                                data-midtrans-pay
                                data-snap-token="{{ $activeOrder->snap_token }}"
                                data-token-url="{{ route('cafe.orders.snap-token', $activeOrder) }}"
                                data-status-url="{{ $cafeStatusUrl }}"
                                data-auto-open="{{ session('open_cafe_snap') ? 'true' : 'false' }}"
                                class="w-full py-3 bg-primary text-primary-foreground font-bold rounded-sm hover:bg-primary/90 transition-colors cursor-pointer"
                            >
                                Bayar Pesanan via Midtrans
                            </button>
                            <button
                                type="button"
                                data-midtrans-check
                                data-status-url="{{ $cafeStatusUrl }}"
                                class="w-full py-2.5 border border-border bg-background text-foreground rounded-sm text-xs font-semibold hover:bg-secondary/60 transition-colors cursor-pointer"
                            >
                                Cek Status Pembayaran
                            </button>
                        </div>
                    @elseif (! $cafePaid)
                        <p class="text-sm text-muted-foreground mb-6">Pesanan menunggu konfirmasi dan pembayaran. Silakan tunggu informasi dari staf hotel.</p>
                    @else
                        <p class="text-sm text-primary font-medium mb-6">Pembayaran pesanan kafe telah diterima. Pesanan Anda segera disiapkan.</p>
                    @endif

                    <a href="{{ route('cafe.index') }}" class="block w-full py-3 border border-border bg-background text-foreground font-bold rounded-sm hover:bg-secondary/60 transition-colors">Pesan Lagi</a>
                </div>
            @else
                @auth
                <form data-cafe-form method="POST" action="{{ route('cafe.orders.store') }}" class="grid md:grid-cols-[1fr_360px] gap-10">
                    @csrf
                    <div class="space-y-12">
                        <div>
                            <div class="flex items-center gap-6 mb-6 border-b border-border">
                                @foreach ($categories as $index => $category)
                                    <button data-cafe-category="{{ $category->slug }}" type="button" class="font-serif text-2xl pb-3 transition-colors {{ $index === 0 ? 'text-primary border-b-2 border-primary' : 'text-muted-foreground hover:text-foreground' }}">{{ $category->name }}</button>
                                @endforeach
                            </div>
                            @error('items')<p class="text-sm text-red-700 mb-3">{{ $message }}</p>@enderror
                            @foreach ($categories as $index => $category)
                                <div data-category-panel="{{ $category->slug }}" class="grid sm:grid-cols-2 gap-4 {{ $index > 0 ? 'hidden' : '' }}">
                                    @foreach ($category->items as $item)
                                        <article class="border rounded-sm overflow-hidden flex bg-card border-border hover:border-primary/50 transition-colors">
                                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-24 object-cover" loading="lazy">
                                            <div class="p-4 flex-1 flex flex-col">
                                                <div class="font-serif text-lg">{{ $item->name }}</div>
                                                @if ($item->description)
                                                    <p class="text-xs text-muted-foreground mt-1">{{ $item->description }}</p>
                                                @endif
                                                <div class="text-primary font-bold mt-1">{{ Number::currency($item->price, 'IDR', 'id') }}</div>
                                                <button data-add-to-cart type="button" data-item-id="{{ $item->id }}" data-item-name="{{ $item->name }}" data-item-price="{{ $item->price }}" class="mt-auto self-start text-[11px] bg-secondary px-3 py-1.5 rounded-sm font-bold uppercase tracking-wider text-muted-foreground hover:text-foreground transition-colors">+ Tambah</button>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <div>
                            <h2 class="font-serif text-2xl mb-2">Pilih Kamar</h2>
                            <p class="text-sm text-muted-foreground mb-4">Pilih booking aktif Anda. Nama tamu dan nomor kamar akan terisi otomatis.</p>
                            @if ($reservations->isNotEmpty())
                                <label class="block text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Booking kamar
                                    <select name="reservation_id" required class="w-full p-3 border border-border rounded-sm mt-1.5 text-sm font-sans focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary bg-background text-foreground">
                                        <option value="">Pilih booking dan kamar</option>
                                        @foreach ($reservations as $reservation)
                                            @php($reservedRoom = $reservation->items->first()?->room)
                                            @if ($reservedRoom)
                                                <option value="{{ $reservation->id }}" @selected((string) old('reservation_id') === (string) $reservation->id)>
                                                    {{ $reservation->booking_code }} · Kamar {{ $reservedRoom->room_number }} · {{ $reservation->guest->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </label>
                            @else
                                <div class="border border-border bg-card p-4 rounded-sm text-sm text-muted-foreground">
                                    Belum ada booking aktif yang bisa dipilih. Silakan booking kamar dan tunggu konfirmasi terlebih dahulu.
                                    <a href="{{ route('booking.create') }}" class="mt-2 inline-block font-semibold text-primary hover:underline">Booking kamar</a>
                                </div>
                            @endif
                            @error('reservation_id')<p class="text-xs text-red-700 mt-2">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <h2 class="font-serif text-2xl mb-4">Metode Pembayaran</h2>
                            <div class="grid grid-cols-3 gap-3">
                                <button data-payment-tab="transfer" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-primary text-primary-foreground border-primary"><x-icon name="landmark" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">Bank</span></button>
                                <button data-payment-tab="ewallet" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-card hover:border-primary/50 border-border text-muted-foreground"><x-icon name="wallet" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">E-Wallet</span></button>
                                <button data-payment-tab="card" type="button" class="p-3 border rounded-sm flex flex-col items-center gap-1 transition-colors bg-card hover:border-primary/50 border-border text-muted-foreground"><x-icon name="credit-card" class="w-[18px] h-[18px]" /><span class="text-[10px] font-bold uppercase">Kartu</span></button>
                            </div>
                            @foreach ([
                                'transfer' => ['bca' => ['BCA', 'https://www.bca.co.id/-/media/Feature/Card/List-Card/Tentang-BCA/Brand-Assets/Logo-BCA/Logo-BCA_Biru.png'], 'mandiri' => ['Mandiri', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/960px-Bank_Mandiri_logo_2016.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail'], 'bni' => ['BNI', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f0/Bank_Negara_Indonesia_logo_%282004%29.svg/960px-Bank_Negara_Indonesia_logo_%282004%29.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail'], 'bri' => ['BRI', 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_2020.svg']],
                                'ewallet' => ['dana' => ['DANA', 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg'], 'gopay' => ['GoPay', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b1/GoPay_logo.svg/1280px-GoPay_logo.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail&_=20260819070802'], 'ovo' => ['OVO', 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg'], 'shopeepay' => ['ShopeePay', 'https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg']],
                                'card' => ['visa' => ['Visa', 'https://thumb.wikimedia.org/wikipedia/commons/thumb/5/5c/Visa_Inc._logo_%282021%E2%80%93present%29.svg/960px-Visa_Inc._logo_%282021%E2%80%93present%29.svg.png?utm_source=commons.wikimedia.org&utm_campaign=imageinfo&utm_content=thumbnail'], 'mastercard' => ['Mastercard', 'https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg']],
                            ] as $group => $methods)
                                <div data-payment-methods="{{ $group }}" class="{{ $group === 'transfer' ? '' : 'hidden' }} mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach ($methods as $method => [$label, $logo])
                                        <label class="cursor-pointer flex flex-col items-center justify-center gap-2 p-3 border rounded-sm transition-all min-h-20 has-[:checked]:border-primary has-[:checked]:ring-1 has-[:checked]:bg-primary/5 border-border bg-card hover:border-primary/50">
                                            <input type="radio" name="payment_method" value="{{ $method }}" class="sr-only" @checked(old('payment_method', 'bca') === $method)>
                                            <img src="{{ $logo }}" alt="Logo {{ $label }}" loading="lazy" class="h-7 max-w-full object-contain">
                                            <span class="text-[10px] font-bold uppercase">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endforeach
                            @error('payment_method')<p class="text-xs text-red-700 mt-2">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <aside class="md:sticky md:top-24 self-start bg-card border border-border p-6 rounded-sm space-y-4 shadow-[var(--shadow-soft)]">
                        <h3 class="font-serif text-xl border-b border-border pb-4 flex items-center gap-2"><x-icon name="shopping-bag" class="w-5 h-5" />Keranjang</h3>
                        <div data-cart-empty class="text-muted-foreground text-center py-4 text-xs italic">Keranjang masih kosong</div>
                        <div data-cart-items class="text-sm space-y-3"></div>
                        <div data-cart-hidden></div>
                        <div class="flex justify-between font-bold text-lg pt-4 border-t border-border text-primary mt-2"><span>Total</span><span data-cart-total>Rp0</span></div>
                        <button data-order-submit type="submit" disabled class="w-full py-3 mt-4 bg-primary text-primary-foreground font-bold rounded-sm disabled:opacity-50 hover:bg-primary/90 transition-colors">Pesan &amp; Antar Sekarang</button>
                        <p class="text-[10px] text-center text-muted-foreground">Pembayaran diproses aman melalui Midtrans.</p>
                    </aside>
                </form>
                @else
                    <div class="space-y-10">
                        @foreach ($categories as $category)
                            <section>
                                <h2 class="font-serif text-2xl mb-4">{{ $category->name }}</h2>
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @foreach ($category->items as $item)
                                        <article class="border rounded-sm overflow-hidden flex bg-card border-border">
                                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-24 object-cover" loading="lazy">
                                            <div class="p-4 flex-1">
                                                <div class="font-serif text-lg">{{ $item->name }}</div>
                                                @if ($item->description)
                                                    <p class="text-xs text-muted-foreground mt-1">{{ $item->description }}</p>
                                                @endif
                                                <div class="text-primary font-bold mt-1">{{ Number::currency($item->price, 'IDR', 'id') }}</div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach

                        <div class="mx-auto max-w-xl rounded-sm border border-border bg-card p-6 text-center">
                            <h2 class="font-serif text-2xl">Masuk untuk memesan</h2>
                            <p class="mt-2 text-sm text-muted-foreground">Anda tetap bisa melihat menu. Untuk membuat pesanan, silakan masuk atau buat akun terlebih dahulu.</p>
                            <div class="mt-5 flex justify-center gap-3">
                                <a href="{{ route('login') }}" class="px-5 py-2 bg-primary text-primary-foreground">Masuk</a>
                                <a href="{{ route('register') }}" class="px-5 py-2 border border-border">Buat akun</a>
                            </div>
                        </div>
                    </div>
                @endauth
            @endif
        </div>
    </section>
@endsection

@if ($midtransEnabled && $midtransClientKey && $activeOrder && ! $activeOrder->isPaid())
    @push('scripts')
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endpush
@endif
