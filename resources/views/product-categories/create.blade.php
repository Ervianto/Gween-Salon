
<x-app-layout>
    <div class="p-6 space-y-6">

        <div>
            <a href="{{ route('product-categories.index') }}"
               class="text-sm text-[#A88769] hover:underline">
                ← Kembali ke Kategori Produk
            </a>

            <h1 class="text-2xl font-bold text-[#49372F] mt-3">
                Tambah Kategori Produk
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan kategori baru untuk mengelompokkan produk salon.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] p-6 max-w-3xl">

            <form action="{{ route('product-categories.store') }}" method="POST">
                @csrf

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-[#49372F] mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               maxlength="100"
                               placeholder="Contoh: Hair Care & Vitamin"
                               class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">

                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#49372F] mb-2">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  placeholder="Masukkan deskripsi kategori..."
                                  class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

                        <a href="{{ route('product-categories.index') }}"
                           class="px-5 py-3 rounded-xl border border-gray-300 text-gray-600 text-sm hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-[#49372F] text-white text-sm font-medium hover:bg-[#60483D]">
                            Simpan Kategori
                        </button>

                    </div>

                </div>
            </form>

        </div>
    </div>
</x-app-layout>
