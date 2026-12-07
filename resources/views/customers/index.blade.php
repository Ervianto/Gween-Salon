
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Data Pelanggan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Kelola data pelanggan Gween Hair & Beauty Studio
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-50 border border-green-200 px-5 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-5 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- HEADER HALAMAN --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

                <div>
                    <h3 class="text-lg font-bold text-[#3B2A23]">
                        Daftar Pelanggan
                    </h3>
                    <p class="text-sm text-[#8B776B] mt-1">
                        Informasi dan data seluruh pelanggan salon.
                    </p>
                </div>

                <a href="{{ route('customers.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382820] transition">
                    <span class="text-lg">+</span>
                    Tambah Pelanggan
                </a>

            </div>

            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="bg-white rounded-2xl p-5 border border-[#E8DCCB] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#8B776B]">
                                Total Pelanggan
                            </p>
                            <h3 class="text-2xl font-bold text-[#49372F] mt-2">
                                {{ number_format($totalCustomers) }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-[#F3EADF] flex items-center justify-center text-2xl">
                            ♙
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#E8DCCB] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#8B776B]">
                                Pelanggan Aktif
                            </p>
                            <h3 class="text-2xl font-bold text-green-700 mt-2">
                                {{ number_format($activeCustomers) }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                            ✓
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#E8DCCB] shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#8B776B]">
                                Pelanggan Nonaktif
                            </p>
                            <h3 class="text-2xl font-bold text-red-600 mt-2">
                                {{ number_format($inactiveCustomers) }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                            ×
                        </div>
                    </div>
                </div>

            </div>

            {{-- TABEL PELANGGAN --}}
            <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm overflow-hidden">

                {{-- FILTER --}}
                <div class="p-5 border-b border-[#F0E7DC]">

                    <form action="{{ route('customers.index') }}"
                          method="GET"
                          class="flex flex-col md:flex-row gap-3">

                        <div class="flex-1">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari nama, kode, nomor HP, atau email..."
                                class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm"
                            >
                        </div>

                        <div class="w-full md:w-48">
                            <select
                                name="status"
                                class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                <option value="">Semua Status</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>
                        </div>

                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#A88769] text-white text-sm font-semibold hover:bg-[#8E7056] transition">
                            Cari
                        </button>

                        <a href="{{ route('customers.index') }}"
                           class="px-5 py-2.5 rounded-xl bg-[#F3EADF] text-[#49372F] text-sm font-semibold hover:bg-[#E8DCCB] text-center transition">
                            Reset
                        </a>

                    </form>

                </div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#FAF7F2] text-[#6E5A4F]">
                            <tr>
                                <th class="px-6 py-4 font-semibold">No.</th>
                                <th class="px-6 py-4 font-semibold">Kode Pelanggan</th>
                                <th class="px-6 py-4 font-semibold">Nama Pelanggan</th>
                                <th class="px-6 py-4 font-semibold">Nomor HP</th>
                                <th class="px-6 py-4 font-semibold">Email</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E7DC]">

                            @forelse($customers as $index => $customer)

                                <tr class="hover:bg-[#FCFAF7] transition">

                                    <td class="px-6 py-4 text-[#8B776B]">
                                        {{ $customers->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-[#A88769]">
                                            {{ $customer->customer_code }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-[#49372F]">
                                            {{ $customer->name }}
                                        </div>
                                        <div class="text-xs text-[#A8998C] mt-1">
                                            {{ $customer->gender === 'male' ? 'Laki-laki' : ($customer->gender === 'female' ? 'Perempuan' : 'Belum diisi') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-[#6E5A4F]">
                                        {{ $customer->phone ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-[#6E5A4F]">
                                        {{ $customer->email ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($customer->is_active)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('customers.show', $customer) }}"
                                               title="Detail"
                                               class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                                <span>⌕</span>
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('customers.edit', $customer) }}"
                                               title="Edit"
                                               class="w-9 h-9 flex items-center justify-center rounded-lg bg-[#F3EADF] text-[#49372F] hover:bg-[#E8DCCB] transition">
                                                <span>✎</span>
                                            </a>

                                            {{-- AKTIF / NONAKTIF --}}
                                            <form action="{{ route('customers.toggle-status', $customer) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin mengubah status pelanggan ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        title="{{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        class="w-9 h-9 flex items-center justify-center rounded-lg {{ $customer->is_active ? 'bg-orange-50 text-orange-700 hover:bg-orange-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} transition">
                                                    {{ $customer->is_active ? '⊘' : '✓' }}
                                                </button>
                                            </form>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('customers.destroy', $customer) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ $customer->name }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        title="Hapus"
                                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                    <span>×</span>
                                                </button>
                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">

                                        <div class="text-4xl mb-3">♙</div>

                                        <h3 class="font-semibold text-[#49372F]">
                                            Belum Ada Data Pelanggan
                                        </h3>

                                        <p class="text-sm text-[#A8998C] mt-2">
                                            Silakan tambahkan data pelanggan Gween Salon.
                                        </p>

                                        <a href="{{ route('customers.create') }}"
                                           class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382820] transition">
                                            + Tambah Pelanggan
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                @if($customers->hasPages())
                    <div class="px-5 py-4 border-t border-[#F0E7DC]">
                        {{ $customers->links() }}
                    </div>
                @endif

                <div class="px-5 py-3 bg-[#FAF7F2] text-xs text-[#8B776B]">
                    Menampilkan {{ $customers->count() }} dari {{ $customers->total() }} pelanggan.
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
