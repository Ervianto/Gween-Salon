<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Buat Payroll Baru
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Tentukan periode penggajian karyawan Gween Salon.
            </p>
        </div>

        {{-- FORM PERIODE --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <form action="{{ route('payroll.preview') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Awal Periode
                        </label>

                        <input
                            type="date"
                            name="date_from"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Akhir Periode
                        </label>

                        <input
                            type="date"
                            name="date_to"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                        >
                    </div>

                </div>

                <div class="bg-[#F8F5F0] border border-[#E8DCCB] rounded-lg p-4 text-sm text-gray-700 space-y-2">
                    <p class="font-semibold text-[#3B2A23]">
                        Ketentuan Perhitungan Payroll
                    </p>

                    <ul class="list-disc pl-5 space-y-1">
                        <li>Gaji pokok dihitung prorata berdasarkan hari kalender.</li>
                        <li>Keterlambatan tidak mengurangi gaji.</li>
                        <li>Alpa dan izin dikenakan potongan sesuai pengaturan Owner.</li>
                        <li>Sakit dan cuti tetap dibayar penuh.</li>
                        <li>Komisi stylist yang belum dibayar akan dimasukkan ke Payroll.</li>
                    </ul>
                </div>

                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('payroll.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white hover:bg-[#49372F]"
                    >
                        Lanjutkan Perhitungan
                    </button>

                </div>

            </form>

        </div>

    </div>
</x-app-layout>