<x-app-layout>
    <x-slot name="title">Dashboard admin</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-ink">Dashboard</h1>
                <p class="mt-1 text-sm text-ink-soft">Ringkasan katalog dan stok 9teenclothes.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-primary px-5 py-2.5">
                Tambah produk
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        @include('admin.partials.nav')

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-sand bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Total produk</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-ink">{{ $totalProducts }}</p>
            </div>

            <div class="rounded-lg border border-sand bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Produk aktif</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-ink">{{ $activeProducts }}</p>
            </div>

            <div class="rounded-lg border border-sand bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Stok habis</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight {{ $outOfStock > 0 ? 'text-maroon' : 'text-ink' }}">
                    {{ $outOfStock }}
                </p>
            </div>

            <div class="rounded-lg border border-sand bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-soft">Seri koleksi</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-ink">{{ $totalSeries }}</p>
            </div>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <section class="rounded-lg border border-sand bg-white" aria-labelledby="stok-rendah">
                <div class="border-b border-sand px-5 py-4">
                    <h2 id="stok-rendah" class="text-sm font-semibold text-ink">Stok menipis (3 unit atau kurang)</h2>
                </div>

                @if ($lowStock->isEmpty())
                    <p class="px-5 py-6 text-sm text-ink-soft">Belum ada produk dengan stok 3 unit atau kurang.</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($lowStock as $item)
                            <li class="flex items-center justify-between gap-4 px-5 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $item->name }}</p>
                                    <p class="text-xs text-ink-soft">{{ $item->series->name }}</p>
                                </div>

                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="text-sm font-medium {{ $item->stock === 0 ? 'text-maroon' : 'text-ink' }}">
                                        {{ $item->stock }} unit
                                    </span>
                                    <a href="{{ route('admin.products.edit', $item) }}"
                                       class="text-sm font-medium text-denim hover:text-denim-dark">
                                        Ubah
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="rounded-lg border border-sand bg-white" aria-labelledby="produk-terbaru">
                <div class="border-b border-sand px-5 py-4">
                    <h2 id="produk-terbaru" class="text-sm font-semibold text-ink">Produk terbaru</h2>
                </div>

                @if ($latestProducts->isEmpty())
                    <p class="px-5 py-6 text-sm text-ink-soft">Belum ada produk. Mulai dengan menambah produk pertama.</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($latestProducts as $item)
                            <li class="flex items-center justify-between gap-4 px-5 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $item->name }}</p>
                                    <p class="text-xs text-ink-soft">{{ $item->series->name }}</p>
                                </div>

                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="text-xs text-ink-soft">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <a href="{{ route('admin.products.show', $item) }}"
                                       class="text-sm font-medium text-denim hover:text-denim-dark">
                                        Lihat
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
