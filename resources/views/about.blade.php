<x-app-layout>
    <x-slot name="title">Tentang Kami</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-medium uppercase tracking-wide text-denim">Tentang kami</p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Brand fesyen wanita lokal dari Bogor
            </h1>
            <p class="mt-3 text-base leading-relaxed text-ink-soft">
                9teenclothes merancang pakaian yang praktis dipadupadankan untuk kegiatan
                sehari-hari maupun acara khusus.
            </p>
        </div>

        <div class="mt-10 grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
            <div class="space-y-8">
                <section aria-labelledby="cerita">
                    <h2 id="cerita" class="text-lg font-semibold text-ink">Cerita singkat</h2>
                    <div class="mt-3 space-y-3 text-sm leading-relaxed text-ink-soft">
                        <p>
                            Usaha ini berawal dan berkembang sebagai toko daring fesyen wanita,
                            dengan pasar remaja akhir sampai wanita dewasa muda. Seiring
                            bertambahnya pesanan, 9teenclothes membuka toko fisik sekaligus
                            gudang operasional di kawasan Baranangsiang, Bogor Timur.
                        </p>
                        <p>
                            Tim internal terdiri dari owner, admin, dan social media specialist.
                            Produk juga mengikuti program produk lokal di platform e-commerce,
                            dengan desain yang mengutamakan kepraktisan dan kemudahan dipadukan.
                        </p>
                    </div>
                </section>

                <section aria-labelledby="koleksi">
                    <h2 id="koleksi" class="text-lg font-semibold text-ink">Koleksi yang dijual</h2>

                    <dl class="mt-3 divide-y divide-sand border-y border-sand">
                        <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-6">
                            <dt class="text-sm font-medium text-ink">Casual-chic dan feminin</dt>
                            <dd class="text-sm leading-relaxed text-ink-soft">
                                Blouse dengan kerah ruffle, bordir bunga daisy, aksen renda,
                                potongan peplum, dan lengan balon.
                            </dd>
                        </div>

                        <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-6">
                            <dt class="text-sm font-medium text-ink">Smart-casual</dt>
                            <dd class="text-sm leading-relaxed text-ink-soft">
                                Blouse polos, kemeja linen atau katun poplin, dan celana kulot
                                lurus untuk kuliah, kerja, dan hangout.
                            </dd>
                        </div>

                        <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-6">
                            <dt class="text-sm font-medium text-ink">Modest wear</dt>
                            <dd class="text-sm leading-relaxed text-ink-soft">
                                Tunik panjang, kemeja oversized, dan setelan Raya Series dengan
                                potongan tertutup untuk pengguna hijab maupun non-hijab.
                            </dd>
                        </div>

                        <div class="grid gap-1 py-4 sm:grid-cols-[10rem_1fr] sm:gap-6">
                            <dt class="text-sm font-medium text-ink">Kisaran harga</dt>
                            <dd class="text-sm leading-relaxed text-ink-soft">
                                Rp140.000 sampai Rp185.000, tergantung model dan seri koleksi.
                            </dd>
                        </div>
                    </dl>
                </section>

                <section aria-labelledby="bahan">
                    <h2 id="bahan" class="text-lg font-semibold text-ink">Bahan yang dipakai</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                        Bahan dipilih yang ringan, menyerap keringat, dan nyaman untuk iklim tropis:
                        katun, linen, viscose rayon, cotton tencel, knit lembut, serta denim untuk
                        atasan, vest, dan rok jeans.
                    </p>
                </section>
            </div>

            <aside aria-labelledby="info-toko" class="h-fit rounded-lg border border-sand bg-white p-6">
                <h2 id="info-toko" class="text-sm font-semibold text-ink">Info toko</h2>

                <dl class="mt-4 space-y-4 text-sm">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Alamat</dt>
                        <dd class="mt-1 leading-relaxed text-ink">
                            Komplek Baranang Siang Indah 1, Jl. Jatiluhur IV No. 5 Blok D4,
                            RT.01/RW.04, Baranangsiang, Kec. Bogor Timur, Kota Bogor,
                            Jawa Barat 16144
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Jam operasional</dt>
                        <dd class="mt-1 text-ink">
                            <ul class="space-y-1">
                                <li>Senin sampai Jumat: 09.30 - 16.30 WIB</li>
                                <li>Sabtu: 09.30 - 16.00 WIB</li>
                                <li>Minggu: tutup</li>
                            </ul>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Kontak</dt>
                        <dd class="mt-1">
                            <a href="tel:+6281388225519" class="inline-block py-1 text-ink hover:text-denim">0813-8822-5519</a>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-ink-soft">Kanal penjualan</dt>
                        <dd class="mt-1 leading-relaxed text-ink">Shopee, Tokopedia, dan toko fisik</dd>
                    </div>
                </dl>

                <a href="{{ route('katalog') }}" class="btn-primary mt-6 w-full">Lihat katalog</a>
            </aside>
        </div>
    </div>
</x-app-layout>
