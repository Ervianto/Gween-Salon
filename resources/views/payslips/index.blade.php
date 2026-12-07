<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Slip Gaji Saya
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Lihat dan unduh slip gaji berdasarkan periode penggajian.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- DAFTAR SLIP --}}
        <div class="bg-white rounded-xl border border-[#EDE5DC] shadow-sm overflow-hidden">

            <div class="p-5 border-b border-[#EDE5DC]">
                <h2 class="font-semibold text-[#3B2A23]">
                    Riwayat Slip Gaji
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Slip tersedia setelah payroll diproses oleh Owner.
                </p>
            </div>

            @forelse ($items as $item)
                @php
                    $totalPaid = (float) $item->payments->sum('amount');
                    $remaining = max(0, (float) $item->net_salary - $totalPaid);
                @endphp

                <div class="p-5 border-b border-[#F1EBE5] last:border-b-0 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="space-y-2">
                        <div class="font-semibold text-[#3B2A23]">
                            {{ $item->payroll->period_name }}
                        </div>

                        <div class="text-xs text-gray-500">
                            {{ $item->payroll->date_from->format('d M Y') }}
                            –
                            {{ $item->payroll->date_to->format('d M Y') }}
                        </div>

                        <div class="text-sm text-gray-600">
                            Gaji bersih:
                            <span class="font-semibold text-[#3B2A23]">
                                Rp {{ number_format($item->net_salary, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="text-xs text-gray-500">
                            Sudah dibayar:
                            Rp {{ number_format($totalPaid, 0, ',', '.') }}
                            <span class="mx-1">|</span>
                            Sisa:
                            Rp {{ number_format($remaining, 0, ',', '.') }}
                        </div>

                        @if ($remaining <= 0)
                            <span class="inline-flex rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-medium">
                                Lunas
                            </span>
                        @elseif ($totalPaid > 0)
                            <span class="inline-flex rounded-full bg-yellow-100 text-yellow-700 px-3 py-1 text-xs font-medium">
                                Dibayar Sebagian
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-gray-100 text-gray-600 px-3 py-1 text-xs font-medium">
                                Belum Dibayar
                            </span>
                        @endif
                    </div>

                    <div>
                        <a href="{{ route('payslips.download', $item->id) }}"
                           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#49372F] hover:bg-[#3B2A23] text-white text-sm font-medium transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-4 h-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14"/>
                            </svg>
                            Unduh PDF
                        </a>
                    </div>

                </div>
            @empty
                <div class="p-10 text-center">
                    <div class="text-4xl mb-3">📄</div>
                    <h3 class="font-semibold text-[#3B2A23]">
                        Belum Ada Slip Gaji
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Slip gaji Anda akan muncul di sini setelah Owner memproses payroll.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($items->hasPages())
            <div>
                {{ $items->links() }}
            </div>
        @endif

    </div>
</x-app-layout>