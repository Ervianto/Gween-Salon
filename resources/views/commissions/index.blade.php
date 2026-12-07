
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Manajemen Komisi Stylist
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Kelola komisi layanan dan pembayaran stylist Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#8B7568]">
                        Total Komisi
                    </p>
                    <h3 class="mt-2 text-2xl font-bold text-[#3B2A23]">
                        Rp{{ number_format($totalCommission, 0, ',', '.') }}
                    </h3>
                    <p class="mt-1 text-xs text-[#A18B7E]">
                        Berdasarkan filter yang dipilih
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#8B7568]">
                        Belum Dibayar
                    </p>
                    <h3 class="mt-2 text-2xl font-bold text-amber-600">
                        Rp{{ number_format($unpaidCommission, 0, ',', '.') }}
                    </h3>
                    <p class="mt-1 text-xs text-[#A18B7E]">
                        Komisi yang masih harus dibayarkan
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#8B7568]">
                        Sudah Dibayar
                    </p>
                    <h3 class="mt-2 text-2xl font-bold text-green-600">
                        Rp{{ number_format($paidCommission, 0, ',', '.') }}
                    </h3>
                    <p class="mt-1 text-xs text-[#A18B7E]">
                        Komisi yang telah dibayarkan
                    </p>
                </div>

            </div>

            {{-- FILTER --}}
            <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">

                <div class="mb-4">
                    <h3 class="font-semibold text-[#3B2A23]">
                        Filter Komisi
                    </h3>
                    <p class="mt-1 text-sm text-[#8B7568]">
                        Cari komisi berdasarkan stylist, status, dan periode.
                    </p>
                </div>

                <form method="GET" action="{{ route('commissions.index') }}"
                    class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-[#5D473B]">
                            Stylist
                        </label>

                        <select name="employee_id"
                            class="w-full rounded-xl border-[#E8DDD5] text-sm focus:border-[#A67C64] focus:ring-[#A67C64]">

                            <option value="">Semua Stylist</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    @selected(request('employee_id') == $employee->id)>
                                    {{ $employee->user->name ?? $employee->employee_code }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-[#5D473B]">
                            Status
                        </label>

                        <select name="status"
                            class="w-full rounded-xl border-[#E8DDD5] text-sm focus:border-[#A67C64] focus:ring-[#A67C64]">

                            <option value="">Semua Status</option>
                            <option value="unpaid" @selected(request('status') === 'unpaid')>
                                Belum Dibayar
                            </option>
                            <option value="paid" @selected(request('status') === 'paid')>
                                Sudah Dibayar
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-[#5D473B]">
                            Dari Tanggal
                        </label>

                        <input type="date" name="date_from"
                            value="{{ request('date_from') }}"
                            class="w-full rounded-xl border-[#E8DDD5] text-sm focus:border-[#A67C64] focus:ring-[#A67C64]">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-[#5D473B]">
                            Sampai Tanggal
                        </label>

                        <input type="date" name="date_to"
                            value="{{ request('date_to') }}"
                            class="w-full rounded-xl border-[#E8DDD5] text-sm focus:border-[#A67C64] focus:ring-[#A67C64]">
                    </div>

                    <div class="flex flex-wrap gap-2 md:col-span-2 lg:col-span-4">

                        <button type="submit"
                            class="rounded-xl bg-[#6E4B3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#543728]">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('commissions.index') }}"
                            class="rounded-xl border border-[#E8DDD5] px-5 py-2.5 text-sm font-semibold text-[#6E5A4F] transition hover:bg-[#FAF7F4]">
                            Reset
                        </a>

                        <a href="{{ route('commissions.payouts') }}"
                            class="ml-auto rounded-xl border border-[#A67C64] px-5 py-2.5 text-sm font-semibold text-[#6E4B3A] transition hover:bg-[#FAF7F4]">
                            Riwayat Pembayaran
                        </a>

                    </div>

                </form>
            </div>

            
            {{-- TABEL KOMISI DAN FORM PEMBAYARAN --}}
            <div class="overflow-hidden rounded-2xl border border-[#E8DDD5] bg-white shadow-sm">

                <form method="POST" action="{{ route('commissions.payouts.store') }}">
                    @csrf

                    {{-- HEADER --}}
                    <div class="flex flex-col gap-4 border-b border-[#F0E8E2] px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="font-semibold text-[#3B2A23]">
                                Daftar Komisi
                            </h3>
                            <p class="mt-1 text-sm text-[#8B7568]">
                                Pilih komisi yang akan dibayarkan kepada stylist.
                            </p>
                        </div>

                        @if (request('employee_id'))
                            <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                                <select name="payment_method"
                                    required
                                    class="rounded-xl border-[#E8DDD5] text-sm focus:border-[#A67C64] focus:ring-[#A67C64]">
                                    <option value="">Metode Pembayaran</option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="qris">QRIS</option>
                                    <option value="debit">Debit</option>
                                    <option value="credit">Credit</option>
                                </select>

                                <button type="submit"
                                    onclick="return confirm('Apakah kamu yakin ingin memproses pembayaran komisi yang dipilih?')"
                                    class="rounded-xl bg-[#6E4B3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#543728]">
                                    Proses Pembayaran
                                </button>

                            </div>
                        @else
                            <p class="rounded-xl bg-amber-50 px-4 py-2 text-sm text-amber-700">
                                Pilih stylist pada filter untuk memproses pembayaran.
                            </p>
                        @endif
                    </div>

                    {{-- PESAN VALIDASI --}}
                    @if ($errors->any())
                        <div class="m-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- TABEL --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#F0E8E2]">

                            <thead class="bg-[#FAF7F4]">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-[#8B7568]">

                                    @if (request('employee_id'))
                                        <th class="px-5 py-4 text-center">Pilih</th>
                                    @endif

                                    <th class="px-5 py-4">Tanggal</th>
                                    <th class="px-5 py-4">Stylist</th>
                                    <th class="px-5 py-4">Transaksi</th>
                                    <th class="px-5 py-4">Layanan</th>
                                    <th class="px-5 py-4 text-right">Dasar Komisi</th>
                                    <th class="px-5 py-4 text-center">Persentase</th>
                                    <th class="px-5 py-4 text-right">Komisi</th>
                                    <th class="px-5 py-4 text-center">Status</th>

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#F5EEE9]">

                                @forelse ($commissions as $commission)

                                    <tr class="text-sm text-[#5D473B] transition hover:bg-[#FFFCFA]">

                                        @if (request('employee_id'))
                                            <td class="px-5 py-4 text-center">
                                                @if ($commission->status === 'unpaid')
                                                    <input
                                                        type="checkbox"
                                                        name="commission_ids[]"
                                                        value="{{ $commission->id }}"
                                                        class="commission-checkbox rounded border-[#CBB9AC] text-[#6E4B3A] focus:ring-[#A67C64]">
                                                @else
                                                    <span class="text-xs text-[#A18B7E]">-</span>
                                                @endif
                                            </td>
                                        @endif

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $commission->created_at->format('d/m/Y H:i') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 font-medium text-[#3B2A23]">
                                            {{ $commission->employee->user->name ?? $commission->employee->employee_code ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            {{ $commission->transaction->transaction_number ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            {{ $commission->transactionItem->item_name ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            Rp{{ number_format($commission->commission_base, 0, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            {{ number_format($commission->commission_rate, 2, ',', '.') }}%
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-[#3B2A23]">
                                            Rp{{ number_format($commission->commission_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            @if ($commission->status === 'paid')
                                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Sudah Dibayar
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                                    Belum Dibayar
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="{{ request('employee_id') ? 9 : 8 }}"
                                            class="px-5 py-12 text-center">
                                            <p class="font-medium text-[#6E5A4F]">
                                                Belum ada data komisi.
                                            </p>
                                            <p class="mt-1 text-sm text-[#A18B7E]">
                                                Komisi akan muncul setelah transaksi layanan berhasil dilakukan.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    @if ($commissions->hasPages())
                        <div class="border-t border-[#F0E8E2] px-5 py-4">
                            {{ $commissions->links() }}
                        </div>
                    @endif

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
