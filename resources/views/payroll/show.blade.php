<x-app-layout>
    <div class="p-6 space-y-6">
        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Detail Payroll
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Rincian penggajian karyawan Gween Salon.
                </p>
            </div>

            <a href="{{ route('payroll.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold">
                Kembali
            </a>
        </div>

        {{-- INFORMASI PAYROLL --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex flex-col md:flex-row md:justify-between gap-4">

                <div>
                    <p class="text-sm text-gray-500">Nomor Payroll</p>
                    <h2 class="text-lg font-bold text-[#3B2A23]">
                        {{ $payroll->payroll_number }}
                    </h2>

                    <p class="text-sm text-gray-600 mt-2">
                        Periode: {{ $payroll->period_name }}
                    </p>

                    <p class="text-sm text-gray-600">
                        Tanggal:
                        {{ $payroll->date_from->translatedFormat('d F Y') }}
                        -
                        {{ $payroll->date_to->translatedFormat('d F Y') }}
                    </p>

                    <p class="text-sm text-gray-600">
                        Dibuat oleh: {{ $payroll->creator?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-2">Status Payroll</p>

                    @if($payroll->status === 'draft')
                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-sm font-semibold">
                            Draft
                        </span>
                    @elseif($payroll->status === 'processed')
                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold">
                            Diproses
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold">
                            Lunas
                        </span>
                    @endif
                </div>

            </div>
        </div>
        {{-- AKSI PEMROSESAN PAYROLL --}}
        @if($payroll->status === 'draft')

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h2 class="font-bold text-[#3B2A23]">
                            Finalisasi Payroll
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Pastikan seluruh komponen gaji karyawan sudah benar sebelum diproses.
                        </p>
                    </div>

                    <form action="{{ route('payroll.process', $payroll->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin memproses Payroll ini? Setelah diproses, komponen gaji tidak dapat diubah lagi.')">

                        @csrf

                        <button type="submit"
                                class="px-5 py-3 rounded-lg bg-[#3B2A23] text-white font-semibold text-sm hover:bg-[#49372F]">
                            Proses Payroll
                        </button>

                    </form>

                </div>

            </div>

        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            @php
                $cards = [
                    ['label' => 'Gaji Pokok', 'value' => $payroll->total_basic_salary],
                    ['label' => 'Tunjangan', 'value' => $payroll->total_allowances],
                    ['label' => 'Bonus', 'value' => $payroll->total_bonuses],
                    ['label' => 'Total Potongan', 'value' => $payroll->total_deductions],
                    ['label' => 'Total Gaji Bersih', 'value' => $payroll->total_net_salary],
                ];
            @endphp

            @foreach($cards as $card)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
                    <p class="text-xs text-gray-500">
                        {{ $card['label'] }}
                    </p>
                    <p class="text-lg font-bold text-[#3B2A23] mt-2">
                        Rp {{ number_format($card['value'], 0, ',', '.') }}
                    </p>
                </div>
            @endforeach

        </div>

        {{-- RINCIAN KARYAWAN --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-[#3B2A23]">
                    Rincian Gaji Karyawan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Daftar gaji pokok, komisi, tunjangan, bonus, dan potongan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-4 py-3 text-left">Karyawan</th>
                            <th class="px-4 py-3 text-right">Gaji Pokok</th>
                            <th class="px-4 py-3 text-right">Komisi</th>
                            <th class="px-4 py-3 text-right">Tunjangan</th>
                            <th class="px-4 py-3 text-right">Bonus</th>
                            <th class="px-4 py-3 text-right">Potongan</th>
                            <th class="px-4 py-3 text-right">Gaji Bersih</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($payroll->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-gray-800">
                                        {{ $item->employee->user?->name ?? 'Nama tidak tersedia' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $item->employee->employee_code ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($item->basic_salary, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($item->commission_amount, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($item->allowances, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($item->bonuses, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap text-red-600">
                                    Rp {{ number_format($item->total_deductions, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap font-bold text-[#3B2A23]">
                                    Rp {{ number_format($item->net_salary, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if(in_array($payroll->status, ['processed', 'paid']))
                                        <a href="{{ route('payslips.download', $item->id) }}"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#49372F] hover:bg-[#3B2A23] text-white text-xs font-semibold transition">
                                            <span>📄</span>
                                            Unduh PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Belum tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada rincian karyawan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
        {{-- PENGATURAN KOMPONEN GAJI --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-5">

            <div>
                <h2 class="font-bold text-[#3B2A23]">
                    Pengaturan Komponen Gaji
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Tambahkan tunjangan, bonus, kasbon, atau potongan lainnya untuk setiap karyawan.
                </p>
            </div>

            @if($payroll->status === 'draft')

                @foreach($payroll->items as $item)

                    <form action="{{ route('payroll.items.components.update', [$payroll->id, $item->id]) }}"
                        method="POST"
                        class="border border-gray-200 rounded-xl p-4 space-y-4">

                        @csrf
                        @method('PUT')

                        <div>
                            <h3 class="font-semibold text-[#3B2A23]">
                                {{ $item->employee->user?->name ?? 'Nama tidak tersedia' }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                {{ $item->employee->employee_code ?? '-' }}
                            </p>
                        </div>

                        {{-- DAFTAR KOMPONEN --}}
                        <div class="space-y-3 component-list"
                            data-next-index="{{ $item->components->count() }}">

                            @foreach($item->components as $index => $component)

                                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end component-row">

                                    <div>
                                        <label class="text-xs text-gray-500">Jenis</label>
                                        <select name="components[{{ $index }}][component_type]"
                                                required
                                                class="w-full rounded-lg border-gray-300 text-sm">
                                            <option value="allowance" @selected($component->component_type === 'allowance')>Tunjangan</option>
                                            <option value="bonus" @selected($component->component_type === 'bonus')>Bonus / Insentif</option>
                                            <option value="loan" @selected($component->component_type === 'loan')>Kasbon / Pinjaman</option>
                                            <option value="deduction" @selected($component->component_type === 'deduction')>Potongan Lainnya</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="text-xs text-gray-500">Nama Komponen</label>
                                        <input type="text"
                                            name="components[{{ $index }}][component_name]"
                                            value="{{ $component->component_name }}"
                                            required
                                            class="w-full rounded-lg border-gray-300 text-sm">
                                    </div>

                                    <div>
                                        <label class="text-xs text-gray-500">Nominal (Rp)</label>
                                        <input type="number"
                                            name="components[{{ $index }}][amount]"
                                            value="{{ $component->amount }}"
                                            min="0"
                                            step="1000"
                                            required
                                            class="w-full rounded-lg border-gray-300 text-sm">
                                    </div>

                                    <div>
                                        <label class="text-xs text-gray-500">Catatan</label>
                                        <input type="text"
                                            name="components[{{ $index }}][notes]"
                                            value="{{ $component->notes }}"
                                            class="w-full rounded-lg border-gray-300 text-sm">
                                    </div>

                                    <button type="button"
                                            class="remove-component px-3 py-2 rounded-lg bg-red-50 text-red-600 text-sm hover:bg-red-100">
                                        Hapus
                                    </button>

                                </div>

                            @endforeach

                        </div>

                        {{-- TEMPLATE KOMPONEN BARU --}}
                        <template class="component-template">
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end component-row">

                                <div>
                                    <label class="text-xs text-gray-500">Jenis</label>
                                    <select name="components[__INDEX__][component_type]"
                                            required
                                            class="w-full rounded-lg border-gray-300 text-sm">
                                        <option value="allowance">Tunjangan</option>
                                        <option value="bonus">Bonus / Insentif</option>
                                        <option value="loan">Kasbon / Pinjaman</option>
                                        <option value="deduction">Potongan Lainnya</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-xs text-gray-500">Nama Komponen</label>
                                    <input type="text"
                                        name="components[__INDEX__][component_name]"
                                        placeholder="Contoh: Uang Transport"
                                        required
                                        class="w-full rounded-lg border-gray-300 text-sm">
                                </div>

                                <div>
                                    <label class="text-xs text-gray-500">Nominal (Rp)</label>
                                    <input type="number"
                                        name="components[__INDEX__][amount]"
                                        min="0"
                                        step="1000"
                                        placeholder="0"
                                        required
                                        class="w-full rounded-lg border-gray-300 text-sm">
                                </div>

                                <div>
                                    <label class="text-xs text-gray-500">Catatan</label>
                                    <input type="text"
                                        name="components[__INDEX__][notes]"
                                        placeholder="Opsional"
                                        class="w-full rounded-lg border-gray-300 text-sm">
                                </div>

                                <button type="button"
                                        class="remove-component px-3 py-2 rounded-lg bg-red-50 text-red-600 text-sm hover:bg-red-100">
                                    Hapus
                                </button>

                            </div>
                        </template>

                        <button type="button"
                                class="add-component px-4 py-2 rounded-lg border border-[#3B2A23] text-[#3B2A23] text-sm font-semibold hover:bg-[#F8F5F0]">
                            + Tambah Komponen
                        </button>

                        <button type="submit"
                                class="px-4 py-2 bg-[#3B2A23] text-white rounded-lg text-sm font-semibold hover:bg-[#49372F]">
                            Simpan Komponen
                        </button>

                    </form>

                @endforeach

            @else

                <p class="text-sm text-gray-500">
                    Payroll sudah diproses. Komponen gaji tidak dapat diubah.
                </p>

            @endif

        </div>
        {{-- PEMBAYARAN GAJI --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-5">

    <div>
        <h2 class="font-bold text-[#3B2A23]">
            Pembayaran Gaji Karyawan
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Catat pembayaran gaji secara penuh maupun bertahap.
        </p>
    </div>

    @foreach($payroll->items as $item)

        @php
            $totalPaid = $item->payments->sum('amount');
            $remaining = max(0, $item->net_salary - $totalPaid);
        @endphp

        <div class="border border-gray-200 rounded-xl p-4 space-y-4">

            {{-- IDENTITAS DAN STATUS --}}
            <div class="flex flex-col sm:flex-row sm:justify-between gap-3">

                <div>
                    <h3 class="font-semibold text-[#3B2A23]">
                        {{ $item->employee->user?->name ?? 'Nama tidak tersedia' }}
                    </h3>

                    <p class="text-xs text-gray-500">
                        {{ $item->employee->employee_code }}
                    </p>
                </div>

                @if($remaining <= 0)
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold h-fit">
                        Lunas
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold h-fit">
                        Belum Lunas
                    </span>
                @endif

            </div>

            {{-- RINGKASAN PEMBAYARAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Gaji Bersih</p>
                    <p class="font-bold text-[#3B2A23]">
                        Rp {{ number_format($item->net_salary, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-green-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Sudah Dibayar</p>
                    <p class="font-bold text-green-700">
                        Rp {{ number_format($totalPaid, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-yellow-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">Sisa Pembayaran</p>
                    <p class="font-bold text-yellow-700">
                        Rp {{ number_format($remaining, 0, ',', '.') }}
                    </p>
                </div>

            </div>

            {{-- RIWAYAT PEMBAYARAN --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    Riwayat Pembayaran
                </h4>

                @forelse($item->payments as $payment)

                    <div class="flex flex-col sm:flex-row sm:justify-between gap-2 border-b border-gray-100 py-3 text-sm">

                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $payment->payment_number }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ $payment->payment_date->translatedFormat('d F Y') }}
                                ·
                                {{ ucfirst($payment->payment_method) }}
                            </p>

                            @if($payment->reference_number)
                                <p class="text-xs text-gray-500">
                                    Referensi: {{ $payment->reference_number }}
                                </p>
                            @endif
                        </div>

                        <div class="sm:text-right">
                            <p class="font-bold text-green-700">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Oleh: {{ $payment->paidBy?->name ?? '-' }}
                            </p>
                        </div>

                    </div>

                @empty
                    <p class="text-sm text-gray-400">
                        Belum ada pembayaran.
                    </p>
                @endforelse

            </div>

            {{-- FORM PEMBAYARAN --}}
                @if($payroll->status === 'processed' && $remaining > 0)

                    <form action="{{ route('payroll.items.payments.store', [$payroll->id, $item->id]) }}"
                        method="POST"
                        class="bg-[#F8F5F0] rounded-xl p-4 space-y-4">

                        @csrf

                        <h4 class="font-semibold text-[#3B2A23]">
                            Catat Pembayaran
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Pembayaran
                                </label>

                                <input type="date"
                                    name="payment_date"
                                    value="{{ now()->toDateString() }}"
                                    required
                                    class="w-full rounded-lg border-gray-300 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nominal Pembayaran (Rp)
                                </label>

                                <input type="number"
                                    name="amount"
                                    min="1"
                                    max="{{ $remaining }}"
                                    step="0.01"
                                    required
                                    placeholder="Masukkan nominal"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Metode Pembayaran
                                </label>

                                <select name="payment_method"
                                        required
                                        class="w-full rounded-lg border-gray-300 text-sm">

                                    <option value="">Pilih Metode</option>
                                    <option value="cash">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="qris">QRIS</option>
                                    <option value="debit">Debit</option>
                                    <option value="credit">Kredit</option>

                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nomor Referensi
                                </label>

                                <input type="text"
                                    name="reference_number"
                                    maxlength="100"
                                    placeholder="Opsional"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Catatan
                                </label>

                                <textarea name="notes"
                                        rows="2"
                                        class="w-full rounded-lg border-gray-300 text-sm"
                                        placeholder="Catatan pembayaran (opsional)"></textarea>
                            </div>

                        </div>

                        <button type="submit"
                                onclick="return confirm('Simpan pembayaran gaji karyawan ini?')"
                                class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#49372F]">
                            Simpan Pembayaran
                        </button>

                    </form>

                @elseif($payroll->status === 'draft')

                    <p class="text-sm text-gray-500">
                        Pembayaran belum tersedia karena Payroll masih Draft.
                    </p>

                @elseif($payroll->status === 'paid' || $remaining <= 0)

                    <p class="text-sm text-green-700 font-medium">
                        Pembayaran gaji karyawan ini sudah lunas.
                    </p>

                @endif

            </div>

        @endforeach

    </div>

    </div>
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.component-list').forEach(function (list) {

            const form = list.closest('form');
            const template = form.querySelector('.component-template');
            const addButton = form.querySelector('.add-component');

            let nextIndex = parseInt(list.dataset.nextIndex || 0);

            addButton.addEventListener('click', function () {

                let html = template.innerHTML.replaceAll(
                    '__INDEX__',
                    nextIndex
                );

                list.insertAdjacentHTML('beforeend', html);

                nextIndex++;
            });

            list.addEventListener('click', function (event) {

                if (event.target.classList.contains('remove-component')) {
                    event.target.closest('.component-row').remove();
                }

            });

        });

    });
    </script>
    @endpush
</x-app-layout>