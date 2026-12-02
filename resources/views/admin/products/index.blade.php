<x-app-layout>
    <x-slot name="title">Kelola produk</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-ink">Produk</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $products->total() }} produk tersimpan.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-primary px-5 py-2.5">
                Tambah produk
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @include('admin.partials.nav')

        @if (session('success'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-lg border border-sand bg-white">
            @if ($products->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm text-ink-soft">Belum ada produk.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-primary mt-4 px-5 py-2.5">
                        Tambah produk pertama
                    </a>
                </div>
            @else
                <p class="border-b border-sand px-4 py-2 text-xs text-ink-soft sm:hidden">
                    Geser tabel ke samping untuk melihat harga, stok, dan aksi.
                </p>

                <div class="overflow-x-auto" role="region" aria-label="Tabel produk" tabindex="0">
                    <table class="min-w-[760px] w-full divide-y divide-sand text-left">
                        <thead class="bg-paper">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-ink-soft">Produk</th>
                                <th scope="col" class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-ink-soft">Seri</th>
                                <th scope="col" class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-ink-soft">Harga</th>
                                <th scope="col" class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-ink-soft">Stok</th>
                                <th scope="col" class="px-4 py-3 text-xs font-medium uppercase tracking-wide text-ink-soft">Status</th>
                                <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-ink-soft">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-sand">
                            @foreach ($products as $product)
                                <tr class="hover:bg-paper">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($product->image)
                                                <img src="{{ Storage::disk('public')->url($product->image) }}"
                                                     alt=""
                                                     width="40" height="40"
                                                     loading="lazy"
                                                     class="h-10 w-10 shrink-0 rounded-md border border-sand object-cover">
                                            @else
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-sand bg-paper text-[10px] text-ink-soft">
                                                    Kosong
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-medium text-ink">{{ $product->name }}</p>
                                                <p class="truncate text-xs text-ink-soft">{{ $product->slug }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-ink-soft">
                                        {{ $product->series->name }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-ink">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium {{ $product->stock === 0 ? 'text-maroon' : 'text-ink' }}">
                                        {{ $product->stock }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="inline-flex items-center gap-1.5 text-xs text-ink-soft">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $product->is_active ? 'bg-emerald-600' : 'bg-ink-soft' }}" aria-hidden="true"></span>
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <div class="flex items-center justify-end gap-4">
                                            <a href="{{ route('admin.products.show', $product) }}"
                                               class="text-sm font-medium text-denim hover:text-denim-dark">Lihat</a>

                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="text-sm font-medium text-denim hover:text-denim-dark">Edit</a>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-sm font-medium text-maroon hover:underline"
                                                        onclick="return confirm('Hapus produk ini? Tindakan ini tidak bisa dibatalkan.')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-sand px-4 py-3">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
