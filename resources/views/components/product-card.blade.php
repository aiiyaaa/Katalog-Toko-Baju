@props(['product'])

@php
    $imageUrl = $product->image ? Storage::disk('public')->url($product->image) : null;
@endphp

<article class="group card-interactive flex flex-col overflow-hidden rounded-lg border border-sand bg-white">
    <a href="{{ route('produk.show', $product) }}" class="block" tabindex="-1" aria-hidden="true">
        <div class="aspect-[3/4] overflow-hidden bg-sand {{ $imageUrl ? 'skeleton' : '' }}">
            @if ($imageUrl)
                <img src="{{ $imageUrl }}"
                     alt="{{ $product->name }}"
                     width="600"
                     height="800"
                     loading="lazy"
                     class="relative z-10 h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:scale-100">
            @else
                <div class="flex h-full items-center justify-center px-4 text-center text-xs text-ink-soft">
                    Gambar belum tersedia
                </div>
            @endif
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs text-ink-soft">{{ $product->series->name }}</p>

        <h3 class="mt-1 text-sm font-medium leading-snug text-ink">
            <a href="{{ route('produk.show', $product) }}" class="inline-block py-1 transition-colors hover:text-denim">
                {{ $product->name }}
            </a>
        </h3>

        <p class="mt-2 text-sm font-semibold text-ink">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <p class="mt-auto flex items-center gap-1.5 pt-3 text-xs text-ink-soft">
            <span class="h-1.5 w-1.5 rounded-full {{ $product->stock > 0 ? 'bg-emerald-600' : 'bg-maroon' }}" aria-hidden="true"></span>
            {{ $product->stock > 0 ? 'Tersedia' : 'Stok habis' }}
        </p>
    </div>
</article>
