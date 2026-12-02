<x-app-layout>
    <x-slot name="title">Edit {{ $product->name }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-ink">Edit produk</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $product->name }}</p>
            </div>

            <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-denim hover:text-denim-dark">
                Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @include('admin.partials.nav')

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="rounded-lg border border-sand bg-white p-5 sm:p-6">
            @csrf
            @method('PUT')

            @include('admin.products._form', ['product' => $product])

            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-sand pt-5">
                <a href="{{ route('admin.products.index') }}" class="btn-ghost px-5 py-2.5">Batal</a>
                <x-primary-button>Perbarui produk</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
