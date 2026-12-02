@php
    $product = $product ?? null;
@endphp

<div class="space-y-6">
    <div>
        <label for="series_id" class="field-label">Seri / koleksi</label>
        <select id="series_id" name="series_id" class="field-input" required>
            @foreach ($series as $s)
                <option value="{{ $s->id }}" {{ (string) old('series_id', $product?->series_id) === (string) $s->id ? 'selected' : '' }}>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
        @error('series_id')
            <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="field-label">Nama produk</label>
        <input id="name" name="name" type="text" required
               class="field-input"
               value="{{ old('name', $product?->name) }}">
        @error('name')
            <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="field-label">Slug (URL)</label>
        <input id="slug" name="slug" type="text" required
               class="field-input"
               placeholder="contoh: blouse-ruffle-putih"
               value="{{ old('slug', $product?->slug) }}">
        <p class="mt-1 text-xs text-ink-soft">Dipakai di alamat halaman detail produk. Huruf kecil, angka, dan tanda hubung.</p>
        @error('slug')
            <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="field-label">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="field-input">{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="price" class="field-label">Harga (Rp)</label>
            <input id="price" name="price" type="number" step="0.01" min="0" required
                   class="field-input"
                   value="{{ old('price', $product?->price) }}">
            @error('price')
                <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="stock" class="field-label">Stok</label>
            <input id="stock" name="stock" type="number" min="0" required
                   class="field-input"
                   value="{{ old('stock', $product?->stock ?? 0) }}">
            <p class="mt-1 text-xs text-ink-soft">Jumlah unit yang tersedia.</p>
            @error('stock')
                <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="image" class="field-label">Gambar produk</label>

        @if ($product?->image && Storage::disk('public')->exists($product->image))
            <div class="mb-3 flex items-center gap-3">
                <img src="{{ Storage::disk('public')->url($product->image) }}"
                     alt="{{ $product->name }}"
                     width="80" height="80"
                     class="h-20 w-20 rounded-md border border-sand object-cover">
                <span class="text-xs text-ink-soft">Gambar saat ini. Pilih file baru untuk menggantinya.</span>
            </div>
        @endif

        <input id="image" name="image" type="file" accept="image/*"
               class="block w-full text-sm text-ink-soft file:mr-4 file:rounded-md file:border-0 file:bg-sand file:px-4 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-sand-dark">
        <p class="mt-1 text-xs text-ink-soft">JPG, PNG, atau GIF. Maksimal 2 MB.</p>
        @error('image')
            <p class="mt-1 text-sm text-maroon">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-start gap-2">
        <input id="is_active" name="is_active" type="checkbox" value="1"
               class="mt-0.5 rounded border-sand-dark text-denim focus:ring-denim"
               {{ old('is_active', $product?->is_active ?? true) ? 'checked' : '' }}>
        <label for="is_active" class="text-sm text-ink">
            Tampilkan di katalog publik
        </label>
    </div>
    @error('is_active')
        <p class="text-sm text-maroon">{{ $message }}</p>
    @enderror
</div>

<script>
    (function () {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        if (!nameInput || !slugInput || slugInput.value !== '') {
            return;
        }

        nameInput.addEventListener('input', function () {
            slugInput.value = nameInput.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    })();
</script>
