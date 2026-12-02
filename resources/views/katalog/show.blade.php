<x-app-layout>
    <x-slot name="title">{{ $product->name }}</x-slot>

    @php
        $imageUrl = $product->image ? Storage::disk('public')->url($product->image) : null;
        $whatsappText = urlencode(
            'Halo 9teenclothes, saya tertarik dengan '.$product->name.
            ' ('.route('produk.show', $product).'). Apakah stoknya masih tersedia?'
        );
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-xs font-medium uppercase tracking-wide text-denim">
            <a href="{{ route('katalog') }}" class="inline-block py-1 hover:text-denim-dark">Katalog</a>
            <span class="text-ink-soft">/</span>
            <a href="{{ route('katalog.series', $product->series) }}" class="inline-block py-1 hover:text-denim-dark">{{ $product->series->name }}</a>
        </p>

        <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-12">
            <div>
                <div class="aspect-[3/4] overflow-hidden rounded-lg border border-sand bg-sand {{ $imageUrl ? 'skeleton' : '' }}">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}"
                             alt="{{ $product->name }}"
                             width="800"
                             height="1066"
                             fetchpriority="high"
                             class="relative z-10 h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center px-6 text-center text-sm text-ink-soft">
                            Gambar produk belum tersedia.
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <h1 class="text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-3xl">
                    {{ $product->name }}
                </h1>

                <p class="mt-1 text-sm text-ink-soft">{{ $product->series->name }}</p>

                <p class="mt-5 text-2xl font-semibold text-ink">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="mt-3 flex items-center gap-2 text-sm {{ $product->stock > 0 ? 'text-ink' : 'text-maroon' }}">
                    <span class="h-2 w-2 rounded-full {{ $product->stock > 0 ? 'bg-emerald-600' : 'bg-maroon' }}" aria-hidden="true"></span>
                    {{ $product->stock > 0 ? 'Tersedia, '.$product->stock.' unit' : 'Stok habis' }}
                </p>

                @if ($product->description)
                    <div class="mt-6 border-t border-sand pt-6">
                        <h2 class="text-xs font-medium uppercase tracking-wide text-ink-soft">Deskripsi</h2>
                        <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed text-ink">{{ $product->description }}</p>
                    </div>
                @endif

                <div class="mt-7">
                    @if ($product->stock > 0)
                        <a href="https://wa.me/6281388225519?text={{ $whatsappText }}"
                           target="_blank"
                           rel="noopener"
                           class="btn-primary w-full">
                            Tanya lewat WhatsApp
                        </a>
                    @else
                        <button type="button" disabled
                                class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-md bg-sand-dark px-6 py-3 text-sm font-medium text-ink-soft">
                            Stok habis
                        </button>
                    @endif

                    <p class="mt-3 text-center text-xs text-ink-soft">
                        Nomor WhatsApp toko: 0813-8822-5519
                    </p>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16" aria-labelledby="produk-terkait">
                <h2 id="produk-terkait" class="text-xl font-semibold tracking-tight text-ink">
                    Produk lain dari {{ $product->series->name }}
                </h2>

                <div class="mt-5 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($related as $produk)
                        <x-product-card :product="$produk" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
