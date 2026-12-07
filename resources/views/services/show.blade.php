
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Detail Layanan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi lengkap layanan Gween Salon.
                </p>
            </div>

            <a href="{{ route('services.edit', $service) }}"
               class="px-4 py-2 rounded-lg bg-[#49372F] text-white text-sm hover:bg-[#60483D]">
                Edit Layanan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- INFORMASI LAYANAN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">

                <div class="flex items-start justify-between gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">
                            {{ $service->category->name }}
                        </p>

                        <h3 class="text-2xl font-bold text-[#49372F] mt-1">
                            {{ $service->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $service->description ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    @if ($service->is_active)
                        <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <div class="p-4 bg-[#F8F4EF] rounded-lg">
                        <p class="text-xs text-gray-500">Durasi</p>
                        <p class="text-lg font-semibold text-[#49372F] mt-1">
                            {{ $service->duration_minutes }} menit
                        </p>
                    </div>

                    <div class="p-4 bg-[#F8F4EF] rounded-lg">
                        <p class="text-xs text-gray-500">Model Harga</p>
                        <p class="text-lg font-semibold text-[#49372F] mt-1">
                            {{ $service->pricing_type === 'custom' ? 'Harga Khusus' : 'Panjang Rambut' }}
                        </p>
                    </div>

                    <div class="p-4 bg-[#F8F4EF] rounded-lg">
                        <p class="text-xs text-gray-500">Komisi Stylist</p>
                        <p class="text-lg font-semibold text-[#49372F] mt-1">
                            {{ number_format((float) $service->commission_value, 2, ',', '.') }}%
                        </p>
                    </div>

                </div>
            </div>

            {{-- DAFTAR HARGA --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">
                        Daftar Harga Layanan
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        @if ($service->pricing_type === 'custom')
                            Harga Owner dan Stylist tanpa variasi panjang rambut.
                        @else
                            Harga Owner dan Stylist berdasarkan panjang rambut.
                        @endif
                    </p>
                </div>

                @if ($service->pricing_type === 'custom')

                    {{-- HARGA KHUSUS --}}
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            @foreach (['owner' => 'Owner', 'stylist' => 'Stylist'] as $tier => $label)

                                @php
                                    $price = $service->prices->first(function ($item) use ($tier) {
                                        return $item->price_tier === $tier
                                            && $item->hair_length === 'none';
                                    });
                                @endphp

                                <div class="rounded-xl border border-[#E8DCCB] bg-[#FAF7F2] p-5">
                                    <p class="text-sm text-[#6E5A4F]">
                                        Harga {{ $label }}
                                    </p>

                                    <p class="text-2xl font-bold text-[#49372F] mt-2">
                                        {{ $price ? 'Rp'.number_format((float) $price->price, 0, ',', '.') : '-' }}
                                    </p>
                                </div>

                            @endforeach

                        </div>
                    </div>

                @else

                    {{-- HARGA BERDASARKAN PANJANG RAMBUT --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Tingkat
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Pendek
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Sedang
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Panjang
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach (['owner' => 'Owner', 'stylist' => 'Stylist'] as $tier => $label)
                                    <tr>
                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $label }}
                                        </td>

                                        @foreach (['short', 'medium', 'long'] as $length)
                                            @php
                                                $price = $service->prices->first(function ($item) use ($tier, $length) {
                                                    return $item->price_tier === $tier
                                                        && $item->hair_length === $length;
                                                });
                                            @endphp

                                            <td class="px-6 py-4 text-right text-sm text-gray-700">
                                                {{ $price ? 'Rp'.number_format((float) $price->price, 0, ',', '.') : '-' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                @endif

            </div>

            {{-- BUTTON --}}
            <div class="mt-6">
                <a href="{{ route('services.index') }}"
                   class="inline-flex px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                    ← Kembali ke Daftar Layanan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
