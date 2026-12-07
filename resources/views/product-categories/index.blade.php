
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#49372F]">
                    Kategori Produk
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola kategori produk dan bahan operasional Gween Salon.
                </p>
            </div>

            <a href="{{ route('product-categories.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#49372F] text-white text-sm font-medium hover:bg-[#60483D] transition">
                <span class="text-lg">+</span>
                Tambah Kategori
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- TABEL KATEGORI --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-semibold text-[#49372F]">
                    Daftar Kategori Produk
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Total {{ $categories->total() }} kategori terdaftar.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-[#F8F5F1] text-[#49372F]">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No.</th>
                            <th class="px-5 py-4 font-semibold">Nama Kategori</th>
                            <th class="px-5 py-4 font-semibold">Deskripsi</th>
                            <th class="px-5 py-4 font-semibold text-center">Jumlah Produk</th>
                            <th class="px-5 py-4 font-semibold text-center">Status</th>
                            <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($categories as $index => $category)
                            <tr class="hover:bg-[#FAF8F5] transition">

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $categories->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-[#49372F]">
                                        {{ $category->name }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-500 max-w-xs">
                                    {{ $category->description ?: '-' }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full bg-[#E8DCCB] text-[#49372F] text-xs font-semibold">
                                        {{ $category->products_count }} produk
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if ($category->is_active)
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">

                                        <a href="{{ route('product-categories.show', $category) }}"
                                           class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium hover:bg-blue-100">
                                            Detail
                                        </a>

                                        <a href="{{ route('product-categories.edit', $category) }}"
                                           class="px-3 py-2 rounded-lg bg-amber-50 text-amber-700 text-xs font-medium hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form action="{{ route('product-categories.toggle-status', $category) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin mengubah status kategori ini?')"
                                                    class="px-3 py-2 rounded-lg {{ $category->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} text-xs font-medium">
                                                {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('product-categories.destroy', $category) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                    class="px-3 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                    Belum ada kategori produk.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-5 border-t border-gray-100">
                {{ $categories->links() }}
            </div>

        </div>

    </div>
</x-app-layout>
