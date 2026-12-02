<x-app-layout>
    <x-slot name="title">Halaman tidak ditemukan</x-slot>

    <div class="mx-auto max-w-2xl px-4 py-20 text-center sm:px-6 lg:px-8">
        <p class="text-xs font-medium uppercase tracking-wide text-denim">404</p>

        <h1 class="mt-3 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
            Halaman yang dicari tidak ada
        </h1>

        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
            Alamatnya mungkin salah, atau produknya sudah tidak ditampilkan di katalog.
        </p>

        <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('katalog') }}" class="btn-primary">Lihat katalog</a>
            <a href="{{ route('home') }}" class="btn-ghost">Kembali ke beranda</a>
        </div>
    </div>
</x-app-layout>
