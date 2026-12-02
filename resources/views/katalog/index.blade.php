<x-app-layout>
    <x-slot name="title">{{ isset($series) ? $series->name : 'Katalog' }}</x-slot>

    @php
        $selectedSeries = $series ?? null;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-medium uppercase tracking-wide text-denim">
            <a href="{{ route('katalog') }}" class="inline-block py-1 hover:text-denim-dark">Katalog</a>
            @if ($selectedSeries)
                <span class="text-ink-soft">/ {{ $selectedSeries->name }}</span>
            @endif
            </p>

            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                {{ $selectedSeries ? $selectedSeries->name : 'Semua produk' }}
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                {{ $selectedSeries?->description ?: 'Pilih seri atau cari nama produk untuk mempersempit pilihan.' }}
            </p>
        </div>

        <form method="GET" action="{{ route('katalog') }}"
              class="mt-6 rounded-lg border border-sand bg-white p-4 sm:p-5">
            <div class="grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                <div>
                    <label for="series" class="field-label">Filter seri</label>
                    <select id="series" name="series" class="field-input">
                        <option value="">Semua seri</option>
                        @foreach ($seriesList as $s)
                            <option value="{{ $s->id }}" {{ (string) request('series', $selectedSeries?->id) === (string) $s->id ? 'selected' : '' }}>
                                {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="search" class="field-label">Cari produk</label>
                    <input id="search" name="search" type="search"
                           placeholder="Contoh: blouse"
                           value="{{ request('search') }}"
                           class="field-input">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn-primary w-full px-5 py-2.5 sm:w-auto">Terapkan</button>
                    @if (request()->filled('series') || request()->filled('search'))
                        <a href="{{ route('katalog') }}" class="btn-ghost px-5 py-2.5">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="mt-6 flex items-baseline justify-between gap-4">
            <h2 class="text-lg font-medium text-ink">
                {{ $products->total() }} produk
            </h2>
            @if (request()->filled('search'))
                <p class="text-xs text-ink-soft">Hasil untuk "{{ request('search') }}"</p>
            @endif
        </div>

        @if ($products->isEmpty())
            <div class="mt-4 rounded-lg border border-sand bg-white px-6 py-12 text-center">
                <p class="text-sm text-ink-soft">
                    @if (request()->filled('series') || request()->filled('search'))
                        Tidak ada produk yang cocok dengan filter tersebut.
                    @else
                        Belum ada produk aktif di katalog.
                    @endif
                </p>

                @if (request()->filled('series') || request()->filled('search'))
                    <a href="{{ route('katalog') }}" class="btn-ghost mt-5 px-5 py-2.5">Lihat semua produk</a>
                @endif
            </div>
        @else
            <div class="mt-4 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-3">
                @foreach ($products as $produk)
                    <x-product-card :product="$produk" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
