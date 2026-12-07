
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Edit Produk
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Perbarui informasi produk Gween Salon
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('products.show', $product) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-[#C8B6A6] bg-white px-4 py-2 text-sm font-semibold text-[#3B2A23] shadow-sm transition hover:bg-[#F8F4EF]">
                    &larr; Kembali ke Detail Produk
                </a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-sm">

                <div class="bg-[#5B392B] px-6 py-5">
                    <h3 class="text-lg font-bold text-white">
                        Form Edit Produk
                    </h3>
                    <p class="mt-1 text-sm text-[#EFE5DA]">
                        {{ $product->name }} ({{ $product->sku }})
                    </p>
                </div>

                <form action="{{ route('products.update', $product) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-6">

                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-800">
                            <p class="mb-2 font-bold">Terdapat kesalahan:</p>
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- INFORMASI STOK --}}
                    <div class="mb-6 rounded-xl border border-[#DFD2C5] bg-[#F8F4EF] p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-[#6E5A4F]">
                                    Stok Tersedia Saat Ini
                                </p>

                                <p class="mt-2 text-3xl font-bold text-[#49372F]">
                                    {{ number_format((float) $product->stock_quantity, 3, ',', '.') }}
                                    <span class="text-base font-medium">
                                        {{ $product->unit }}
                                    </span>
                                </p>

                                <p class="mt-2 text-xs text-[#6E5A4F]">
                                    Stok hanya dapat diubah melalui menu Manajemen Stok.
                                </p>
                            </div>

                            <a href="{{ route('inventory.index') }}"
                               class="inline-flex items-center justify-center rounded-xl bg-[#5B392B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#43291F]">
                                Kelola Stok
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        {{-- Kategori --}}
                        <div>
                            <label for="product_category_id"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Kategori Produk <span class="text-rose-600">*</span>
                            </label>

                            <select name="product_category_id"
                                    id="product_category_id"
                                    required
                                    class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('product_category_id', $product->product_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('product_category_id')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nama --}}
                        <div>
                            <label for="name"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Nama Produk <span class="text-rose-600">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $product->name) }}"
                                   maxlength="150"
                                   required
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                            @error('name')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Barcode --}}
                        <div>
                            <label for="barcode"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Barcode
                            </label>

                            <input type="text"
                                   name="barcode"
                                   id="barcode"
                                   value="{{ old('barcode', $product->barcode) }}"
                                   maxlength="100"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                            @error('barcode')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jenis --}}
                        <div>
                            <label for="product_type"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Jenis Produk <span class="text-rose-600">*</span>
                            </label>

                            <select name="product_type"
                                    id="product_type"
                                    required
                                    class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                                <option value="retail" {{ old('product_type', $product->product_type) == 'retail' ? 'selected' : '' }}>
                                    Produk Dijual (Retail)
                                </option>

                                <option value="material" {{ old('product_type', $product->product_type) == 'material' ? 'selected' : '' }}>
                                    Bahan Operasional Salon
                                </option>

                                <option value="both" {{ old('product_type', $product->product_type) == 'both' ? 'selected' : '' }}>
                                    Dijual dan Bahan Operasional
                                </option>

                            </select>

                            @error('product_type')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div>
                            <label for="unit"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Satuan <span class="text-rose-600">*</span>
                            </label>

                            <select name="unit"
                                    id="unit"
                                    required
                                    class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                                @foreach (['pcs', 'botol', 'tube', 'box', 'pack', 'ml', 'liter', 'gram', 'kg', 'set'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
                                        {{ ucfirst($unit) }}
                                    </option>
                                @endforeach

                            </select>

                            @error('unit')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto Produk --}}
                        <div>
                            <label for="image"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Foto Produk
                            </label>

                            <div class="flex items-center gap-4 rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3">

                                <div style="width: 96px; height: 96px; min-width: 96px; overflow: hidden; border-radius: 12px; border: 1px solid #DFD2C5; background-color: #FFFFFF; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">

                                    <img id="imagePreview"
                                         src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                                         alt="Foto produk"
                                         style="width: 96px; height: 96px; object-fit: cover; display: {{ $product->image ? 'block' : 'none' }};">

                                    <div id="imagePlaceholder"
                                         style="display: {{ $product->image ? 'none' : 'block' }}; text-align: center; color: #8A7467;">
                                        <div style="font-size: 20px;">📦</div>
                                        <p style="font-size: 11px;">Belum ada</p>
                                    </div>

                                </div>

                                <div class="min-w-0 flex-1">
                                    <input type="file"
                                           name="image"
                                           id="image"
                                           accept=".jpg,.jpeg,.png,.webp"
                                           class="block w-full text-xs text-[#3B2A23]
                                           file:mr-3 file:cursor-pointer file:rounded-lg file:border-0
                                           file:bg-[#5B392B] file:px-3 file:py-1.5
                                           file:text-xs file:font-semibold file:text-white
                                           hover:file:bg-[#43291F]">

                                    <p class="mt-1.5 text-xs text-[#6E5A4F]">
                                        JPG, JPEG, PNG, WEBP (maks. 2 MB). Kosongkan jika tidak diganti.
                                    </p>

                                    @error('image')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- Harga Beli --}}
                        <div>
                            <label for="purchase_price"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Harga Beli / Modal <span class="text-rose-600">*</span>
                            </label>

                            <input type="number"
                                   name="purchase_price"
                                   id="purchase_price"
                                   value="{{ old('purchase_price', $product->purchase_price) }}"
                                   min="0"
                                   step="0.01"
                                   required
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                            @error('purchase_price')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Harga Jual --}}
                        <div>
                            <label for="selling_price"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Harga Jual
                            </label>

                            <input type="number"
                                   name="selling_price"
                                   id="selling_price"
                                   value="{{ old('selling_price', $product->selling_price) }}"
                                   min="0"
                                   step="0.01"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                            <p class="mt-1 text-xs text-[#6E5A4F]">
                                Wajib untuk produk retail atau both.
                            </p>

                            @error('selling_price')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Minimum Stok --}}
                        <div>
                            <label for="minimum_stock"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Minimum Stok <span class="text-rose-600">*</span>
                            </label>

                            <input type="number"
                                   name="minimum_stock"
                                   id="minimum_stock"
                                   value="{{ old('minimum_stock', $product->minimum_stock) }}"
                                   min="0"
                                   step="0.001"
                                   required
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                            @error('minimum_stock')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="md:col-span-2">
                            <label for="description"
                                   class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Deskripsi Produk
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="3"
                                      class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">{{ old('description', $product->description) }}</textarea>

                            @error('description')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="mt-8 flex flex-col-reverse justify-end gap-3 border-t border-[#EDE4DA] pt-6 sm:flex-row">

                        <a href="{{ route('products.show', $product) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-[#C8B6A6] bg-white px-6 py-2.5 text-sm font-semibold text-[#3B2A23] shadow-sm transition hover:bg-[#F8F4EF]">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#5B392B] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#43291F] focus:outline-none focus:ring-2 focus:ring-[#5B392B] focus:ring-offset-2">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- PREVIEW FOTO --}}
    <script>
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('imagePlaceholder');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
        });
    </script>
</x-app-layout>
