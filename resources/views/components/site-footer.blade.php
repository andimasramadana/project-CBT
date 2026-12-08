<footer class="bg-foreground text-background/90 mt-24">
    <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-10">
        <div class="md:col-span-2">
            <div class="font-serif text-2xl mb-3">{{ $hotelSettings->get('name', 'Wikrama Hotel Bogor') }}</div>
            <p class="text-sm text-background/70 max-w-sm leading-relaxed">
                Penginapan elegan di jantung Kota Bogor — perpaduan kenyamanan modern dengan kehangatan keramahan khas Nusantara.
            </p>
        </div>
        <div>
            <div class="text-xs uppercase tracking-widest text-accent mb-3">Tautan</div>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('rooms.index') }}" class="hover:text-accent">Kamar</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-accent">Tentang Kami</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-accent">Kontak</a></li>
                <li><a href="{{ route('booking.create') }}" class="hover:text-accent">Pesan Kamar</a></li>
            </ul>
        </div>
        <div>
            <div class="text-xs uppercase tracking-widest text-accent mb-3">Hubungi</div>
            <ul class="space-y-2 text-sm text-background/70">
                <li>{{ $hotelSettings->get('address', 'Jalan Raya Wangun, Kelurahan Sindangsari, Kecamatan Bogor Timur, Kota Bogor') }}</li>
                <li>{{ $hotelSettings->get('phone', '+62857 7201 3534') }}</li>
                <li>{{ $hotelSettings->get('email', 'reservasi@wikrama.sch.id') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-background/10">
        <div class="max-w-7xl mx-auto px-6 py-6 text-xs text-background/50 flex justify-between">
            <span>© {{ now()->year }} {{ $hotelSettings->get('name', 'Wikrama Hotel Bogor') }}</span>
            <span>Made with care in Bogor</span>
        </div>
    </div>
</footer>
