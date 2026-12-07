
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Kategori Pengeluaran
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Kelola kategori biaya operasional Gween Salon
                </p>
            </div>

            <a href="{{ route('expense-categories.create') }}"
                class="rounded-xl bg-[#6E4B3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#3B2A23]">
                + Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#E8DDD5] bg-white shadow-sm">

                <div class="border-b border-[#E8DDD5] px-6 py-5">
                    <h3 class="font-bold text-[#3B2A23]">
                        Daftar Kategori Pengeluaran
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E8DDD5]">
                        <thead class="bg-[#FAF7F4]">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-[#6E5A4F]">No.</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-[#6E5A4F]">Nama Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-[#6E5A4F]">Deskripsi</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase text-[#6E5A4F]">Jumlah Transaksi</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase text-[#6E5A4F]">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase text-[#6E5A4F]">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E8DDD5]">
                            @forelse ($categories as $index => $category)
                                <tr class="hover:bg-[#FAF7F4]">
                                    <td class="px-6 py-4 text-sm text-[#6E5A4F]">
                                        {{ $categories->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-semibold text-[#3B2A23]">
                                        {{ $category->name }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-[#6E5A4F]">
                                        {{ $category->description ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-center text-sm text-[#6E5A4F]">
                                        {{ $category->expenses_count }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if ($category->is_active)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('expense-categories.edit', $category) }}"
                                                class="rounded-lg bg-[#F0E8E2] px-3 py-2 text-xs font-semibold text-[#6E4B3A] hover:bg-[#E8DDD5]">
                                                Edit
                                            </a>

                                            @if ($category->expenses_count == 0)
                                                <form action="{{ route('expense-categories.destroy', $category) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-[#8B7568]">
                                        Belum ada kategori pengeluaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="border-t border-[#E8DDD5] px-6 py-4">
                        {{ $categories->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
