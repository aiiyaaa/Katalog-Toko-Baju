@php
    $isDashboard = request()->routeIs('admin.dashboard');
    $isProducts = request()->routeIs('admin.products.*');
@endphp

<nav aria-label="Navigasi admin" class="flex flex-wrap gap-2 border-b border-sand pb-4">
    <a href="{{ route('admin.dashboard') }}"
       class="rounded-md px-3 py-2 text-sm font-medium {{ $isDashboard ? 'bg-denim text-white' : 'text-ink-soft hover:bg-sand hover:text-ink' }}">
        Dashboard
    </a>

    <a href="{{ route('admin.products.index') }}"
       class="rounded-md px-3 py-2 text-sm font-medium {{ $isProducts ? 'bg-denim text-white' : 'text-ink-soft hover:bg-sand hover:text-ink' }}">
        Produk
    </a>

    <a href="{{ route('katalog') }}"
       class="ml-auto rounded-md px-3 py-2 text-sm font-medium text-ink-soft hover:bg-sand hover:text-ink">
        Lihat katalog publik
    </a>
</nav>
