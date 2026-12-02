<x-app-layout>
    <x-slot name="title">Katalog pakaian wanita</x-slot>

    @php
        $heroImage = $hero && $hero->image
            ? Storage::disk('public')->url($hero->image)
            : null;
    @endphp

    <section class="mx-auto max-w-7xl px-4 pb-4 pt-10 sm:px-6 sm:pt-14 lg:px-8">
        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-denim">9teenclothes</p>

                <h1 class="mt-3 text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Pakaian wanita untuk hari biasa dan acara khusus
                </h1>

                <p class="mt-4 max-w-md text-base leading-relaxed text-ink-soft">
                    Blouse, kemeja, tunik, rok, dan cardigan dengan bahan ringan yang nyaman
                    dipakai di iklim tropis. Bisa dilihat langsung di toko Bogor atau dipesan online.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('katalog') }}" class="btn-primary">Lihat katalog</a>
                    <a href="{{ route('about') }}" class="btn-ghost">Tentang kami</a>
                </div>
            </div>

            <div class="order-first lg:order-none">
                <div class="aspect-[4/5] overflow-hidden rounded-lg bg-sand sm:aspect-[3/2] lg:aspect-[4/5] {{ $heroImage ? 'skeleton' : '' }}">
                    @if ($heroImage)
                        <img src="{{ $heroImage }}"
                             alt="{{ $hero->name }}"
                             width="800"
                             height="1000"
                             fetchpriority="high"
                             class="relative z-10 h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center px-6 text-center text-sm text-ink-soft">
                            Foto koleksi belum diunggah. Tambahkan lewat panel admin.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="produk-pilihan">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 id="produk-pilihan" class="text-xl font-semibold tracking-tight text-ink">Produk pilihan</h2>
                <p class="mt-1 text-sm text-ink-soft">Empat produk terbaru yang sedang aktif di katalog.</p>
            </div>

            <a href="{{ route('katalog') }}" class="hidden shrink-0 text-sm font-medium text-denim hover:text-denim-dark sm:block">
                Semua produk
            </a>
        </div>

        @if ($featured->isEmpty())
            <div class="mt-6 rounded-lg border border-sand bg-white p-8 text-center">
                <p class="text-sm text-ink-soft">Belum ada produk aktif. Tambahkan produk lewat panel admin.</p>
            </div>
        @else
            <div class="mt-6 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($featured as $produk)
                    <x-product-card :product="$produk" />
                @endforeach
            </div>
        @endif

        <a href="{{ route('katalog') }}" class="mt-6 inline-block text-sm font-medium text-denim hover:text-denim-dark sm:hidden">
            Semua produk
        </a>
    </section>

    <section class="border-y border-sand bg-white" aria-labelledby="seri-koleksi">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h2 id="seri-koleksi" class="text-xl font-semibold tracking-tight text-ink">Seri koleksi</h2>
            <p class="mt-1 text-sm text-ink-soft">Katalog dikelompokkan per seri supaya lebih mudah dicari.</p>

            @if ($series->isEmpty())
                <p class="mt-6 text-sm text-ink-soft">Belum ada seri koleksi.</p>
            @else
                <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($series as $s)
                        <li>
                            <a href="{{ route('katalog.series', $s) }}"
                               class="card-interactive group flex h-full flex-col justify-between rounded-lg border border-sand p-5 hover:bg-paper">
                                <span class="text-sm font-medium text-ink">{{ $s->name }}</span>
                                <span class="mt-3 text-xs text-ink-soft">
                                    {{ $s->products->where('is_active', true)->count() }} produk aktif
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-3">
            <div>
                <p class="text-sm font-medium text-ink">Toko fisik di Bogor</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                    Bisa datang langsung ke Komplek Baranang Siang Indah 1, Bogor Timur,
                    pada jam operasional.
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-ink">Bahan untuk iklim tropis</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                    Katun, linen, viscose rayon, cotton tencel, knit lembut, dan denim
                    yang ringan serta menyerap keringat.
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-ink">Pesan online atau langsung</p>
                <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                    Pembelian bisa lewat Shopee, Tokopedia, atau tanya stok terbaru
                    via WhatsApp ke 0813-8822-5519.
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
