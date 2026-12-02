<footer class="mt-16 border-t border-sand bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-3">
            <div>
                <p class="text-base font-semibold tracking-tight text-ink">9teenclothes</p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-ink-soft">
                    Pakaian wanita casual-chic untuk sehari-hari dan acara khusus. Toko fisik di Bogor,
                    melayani pembelian langsung maupun online.
                </p>
            </div>

            <nav aria-label="Navigasi footer">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Halaman</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="inline-block py-1.5 text-ink hover:text-denim">Beranda</a></li>
                    <li><a href="{{ route('katalog') }}" class="inline-block py-1.5 text-ink hover:text-denim">Katalog</a></li>
                    <li><a href="{{ route('about') }}" class="inline-block py-1.5 text-ink hover:text-denim">Tentang Kami</a></li>
                </ul>
            </nav>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Kontak</p>
                <ul class="mt-3 space-y-2 text-sm text-ink-soft">
                    <li>
                        <a href="tel:+6281388225519" class="inline-block py-1.5 text-ink hover:text-denim">0813-8822-5519</a>
                    </li>
                    <li class="leading-relaxed">
                        Komplek Baranang Siang Indah 1, Jl. Jatiluhur IV No. 5 Blok D4,
                        Baranangsiang, Bogor Timur, Kota Bogor 16144
                    </li>
                    <li>Senin - Jumat 09.30 - 16.30 WIB</li>
                    <li>Sabtu 09.30 - 16.00 WIB</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-sand pt-6 text-xs text-ink-soft">
            &copy; {{ date('Y') }} 9teenclothes. Semua hak dilindungi.
        </div>
    </div>
</footer>
