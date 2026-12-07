<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Pengaturan Payroll
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Atur nominal potongan gaji karyawan berdasarkan absensi.
                </p>
            </div>

            <a href="{{ route('payroll.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E8DCCB] bg-white px-4 py-2.5 text-sm font-semibold text-[#49372F] shadow-sm transition hover:bg-[#FAF7F2]">
                <span>←</span>
                <span>Kembali ke Payroll</span>
            </a>
        </div>
        

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM PENGATURAN --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Potongan Berdasarkan Absensi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Nominal potongan dihitung berdasarkan jumlah hari pada periode payroll.
                </p>
            </div>

            <form action="{{ route('payroll.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- POTONGAN ALPA --}}
                    <div class="border border-gray-200 rounded-xl p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center">
                                <span class="text-red-600 font-bold">A</span>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Potongan Alpa
                                </h3>
                                <p class="text-xs text-gray-500">
                                    Tidak hadir tanpa keterangan
                                </p>
                            </div>
                        </div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nominal potongan per hari
                        </label>

                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="absence_deduction"
                                min="0"
                                step="0.01"
                                value="{{ old('absence_deduction', $setting->absence_deduction) }}"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                                required
                            >
                        </div>
                    </div>

                    {{-- POTONGAN IZIN --}}
                    <div class="border border-gray-200 rounded-xl p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-yellow-50 flex items-center justify-center">
                                <span class="text-yellow-600 font-bold">I</span>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Potongan Izin
                                </h3>
                                <p class="text-xs text-gray-500">
                                    Tidak hadir dengan izin
                                </p>
                            </div>
                        </div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nominal potongan per hari
                        </label>

                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="permission_deduction"
                                min="0"
                                step="0.01"
                                value="{{ old('permission_deduction', $setting->permission_deduction) }}"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                                required
                            >
                        </div>
                    </div>

                </div>

                {{-- KETERANGAN --}}
                <div class="mt-6 bg-[#F8F5F0] rounded-xl p-4 space-y-2">
                    <h3 class="font-semibold text-[#3B2A23] text-sm">
                        Ketentuan Perhitungan
                    </h3>

                    <ul class="text-sm text-gray-600 space-y-1 list-disc pl-5">
                        <li>Keterlambatan tidak mengurangi gaji.</li>
                        <li>Alpa dikenakan potongan sesuai nominal per hari.</li>
                        <li>Izin dikenakan potongan sesuai nominal per hari.</li>
                        <li>Sakit dan cuti tetap dibayar penuh.</li>
                        <li>Komisi stylist dibayarkan melalui modul payout komisi terpisah.</li>
                    </ul>
                </div>

                {{-- TOMBOL --}}
                <div class="flex justify-end mt-6">
                    <button
                        type="submit"
                        class="px-6 py-3 bg-[#3B2A23] hover:bg-[#49372F] text-white font-semibold rounded-xl transition"
                    >
                        Simpan Pengaturan
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>