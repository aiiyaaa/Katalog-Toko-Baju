<x-app-layout>
    <x-slot name="title">{{ $product->name }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-ink">{{ $product->name }}</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $product->series->name }}</p>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('produk.show', $product) }}" class="text-sm font-medium text-denim hover:text-denim-dark">
                    Lihat di katalog
                </a>

                <a href="{{ route('admin.products.edit', $product) }}" class="btn-primary px-5 py-2.5">
                    Edit produk
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @include('admin.partials.nav')

        <div class="grid gap-6 lg:grid-cols-[280px_1fr]">
            <div class="rounded-lg border border-sand bg-white p-4">
                @if ($product->image && Storage::disk('public')->exists($product->image))
                    <img src="{{ Storage::disk('public')->url($product->image) }}"
                         alt="{{ $product->name }}"
                         width="600" height="800"
                         class="aspect-[3/4] w-full rounded-md border border-sand object-cover">
                @else
                    <div class="flex aspect-[3/4] items-center justify-center rounded-md border border-sand bg-paper px-4 text-center text-sm text-ink-soft">
                        Belum ada gambar
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="rounded-lg border border-sand bg-white p-5">
                    <p class="text-2xl font-semibold text-ink">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 flex items-center gap-2 text-sm">
                        <span class="h-2 w-2 rounded-full {{ $product->stock === 0 ? 'bg-maroon' : 'bg-emerald-600' }}" aria-hidden="true"></span>
                        <span class="{{ $product->stock === 0 ? 'text-maroon' : 'text-ink' }}">
                            {{ $product->stock === 0 ? 'Stok habis' : $product->stock.' unit tersedia' }}
                        </span>
                    </p>

                    @if ($product->description)
                        <div class="mt-5 border-t border-sand pt-4">
                            <h2 class="text-xs font-medium uppercase tracking-wide text-ink-soft">Deskripsi</h2>
                            <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed text-ink">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-lg border border-sand bg-white p-5">
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Seri</dt>
                            <dd class="mt-1 text-ink">{{ $product->series->name }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Status katalog</dt>
                            <dd class="mt-1 text-ink">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Slug</dt>
                            <dd class="mt-1 break-all text-ink">{{ $product->slug }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Diperbarui</dt>
                            <dd class="mt-1 text-ink">{{ $product->updated_at->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-sand bg-white p-5">
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-denim hover:text-denim-dark">
                        Kembali ke daftar produk
                    </a>

                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-sm font-medium text-maroon hover:underline"
                                onclick="return confirm('Hapus produk ini? Tindakan ini tidak bisa dibatalkan.')">
                            Hapus produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
