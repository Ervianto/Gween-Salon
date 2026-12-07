
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Payroll Karyawan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola periode dan pembayaran gaji karyawan Gween Salon.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">

                <a href="{{ route('payroll.settings.index') }}"
                    class="inline-flex items-center justify-center px-5 py-3 bg-[#E8DCCB] hover:bg-[#D8C6B0] text-[#3B2A23] font-semibold rounded-xl transition">
                    ⚙ Pengaturan Payroll
                </a>

                <a href="{{ route('payroll.create') }}"
                    class="inline-flex items-center justify-center px-5 py-3 bg-[#3B2A23] hover:bg-[#49372F] text-white font-semibold rounded-xl transition">
                    + Buat Payroll Baru
                </a>

            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">

            <form action="{{ route('payroll.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Cari Payroll
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nomor atau nama periode..."
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Payroll
                    </label>

                    <select
                        name="status"
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                    >
                        <option value="">Semua Status</option>

                        <option value="draft" @selected(request('status') === 'draft')>
                            Draft
                        </option>

                        <option value="processed" @selected(request('status') === 'processed')>
                            Diproses
                        </option>

                        <option value="paid" @selected(request('status') === 'paid')>
                            Lunas
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2">

                    <button type="submit"
                        class="px-5 py-3 bg-[#3B2A23] hover:bg-[#49372F] text-white rounded-xl font-medium">
                        Cari
                    </button>

                    <a href="{{ route('payroll.index') }}"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium">
                        Reset
                    </a>

                </div>

            </form>

        </div>

        {{-- TABEL PAYROLL --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-[#3B2A23]">
                    Riwayat Periode Penggajian
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Daftar seluruh periode payroll yang telah dibuat.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-5 py-4 text-left">No.</th>
                            <th class="px-5 py-4 text-left">Nomor Payroll</th>
                            <th class="px-5 py-4 text-left">Periode</th>
                            <th class="px-5 py-4 text-center">Karyawan</th>
                            <th class="px-5 py-4 text-right">Total Gaji Bersih</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-left">Dibuat Oleh</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($payrolls as $payroll)

                            <tr class="hover:bg-gray-50">

                                {{-- NOMOR --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $payrolls->firstItem() + $loop->index }}
                                </td>

                                {{-- NOMOR PAYROLL --}}
                                <td class="px-5 py-4 font-semibold text-[#3B2A23]">
                                    {{ $payroll->payroll_number }}
                                </td>

                                {{-- PERIODE --}}
                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">
                                        {{ $payroll->period_name }}
                                    </div>

                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $payroll->date_from->format('d/m/Y') }}
                                        -
                                        {{ $payroll->date_to->format('d/m/Y') }}
                                    </div>
                                </td>

                                {{-- JUMLAH KARYAWAN --}}
                                <td class="px-5 py-4 text-center">
                                    {{ $payroll->items_count }} orang
                                </td>

                                {{-- TOTAL GAJI --}}
                                <td class="px-5 py-4 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($payroll->total_net_salary, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4 text-center">

                                    @if ($payroll->status === 'draft')

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            Draft
                                        </span>

                                    @elseif ($payroll->status === 'processed')

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Diproses
                                        </span>

                                    @else

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Lunas
                                        </span>

                                    @endif

                                </td>

                                {{-- DIBUAT OLEH --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $payroll->creator?->name ?? '-' }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('payroll.show', $payroll->id) }}"
                                            class="px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold whitespace-nowrap">
                                            Detail
                                        </a>

                                        @if ($payroll->status === 'draft')

                                            {{-- EDIT --}}
                                            <a href="{{ route('payroll.show', $payroll->id) }}"
                                                class="px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold whitespace-nowrap">
                                                Edit
                                            </a>

                                            {{-- HAPUS --}}
                                            <form
                                                action="{{ route('payroll.destroy', $payroll->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus Payroll Draft ini? Komponen dan alokasi komisi akan dilepas.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-xs font-semibold whitespace-nowrap">
                                                    Hapus
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-5 py-12 text-center">

                                    <div class="text-gray-400 mb-2">
                                        <span class="text-3xl">📋</span>
                                    </div>

                                    <p class="font-semibold text-gray-600">
                                        Belum Ada Data Payroll
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Periode penggajian yang dibuat akan tampil di sini.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($payrolls->hasPages())

                <div class="p-5 border-t border-gray-100">
                    {{ $payrolls->links() }}
                </div>

            @endif

        </div>

    </div>
</x-app-layout>
