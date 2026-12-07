
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Master Layanan
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Kelola daftar layanan dan harga Gween Salon.
                </p>
            </div>

            <a href="{{ route('services.create') }}"
               style="background-color: #5B392B; color: #FFFFFF; width: auto;"
               class="inline-flex w-fit shrink-0 items-center justify-center gap-2 rounded-xl bg-[#5B392B] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#43291F] focus:outline-none focus:ring-2 focus:ring-[#5B392B] focus:ring-offset-2">
                <span class="text-base leading-none">+</span>
                <span>Tambah Layanan</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-sm">

                <div class="border-b border-[#EDE4DA] bg-[#FCF9F6] px-5 py-4">
                    <h3 class="text-base font-bold text-[#3B2A23]">
                        Daftar Layanan
                    </h3>
                    <p class="mt-0.5 text-sm text-[#6E5A4F]">
                        Total {{ $services->total() }} layanan terdaftar.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] border-collapse text-left text-sm">

                        <thead class="border-b border-[#E5D8CB] bg-[#F3ECE4] text-xs font-bold uppercase tracking-wider text-[#4A3228]">
                            <tr>
                                <th class="whitespace-nowrap px-4 py-3.5 text-left">
                                    Layanan
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-left">
                                    Kategori
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-center">
                                    Durasi
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-center">
                                    Model Harga
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-left">
                                    Daftar Harga
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-center">
                                    Komisi
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-center">
                                    Status
                                </th>

                                <th class="whitespace-nowrap px-4 py-3.5 text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE4DA]">

                            @forelse ($services as $service)

                                <tr class="transition hover:bg-[#FAF6F2]">

                                    {{-- NAMA LAYANAN --}}
                                    <td class="px-4 py-3.5 align-top">
                                        <div class="font-semibold text-[#2E1F18]">
                                            {{ $service->name }}
                                        </div>

                                        <div class="mt-1 max-w-xs text-xs text-[#6E5A4F]">
                                            {{ $service->description ?: 'Tidak ada deskripsi' }}
                                        </div>
                                    </td>

                                    {{-- KATEGORI --}}
                                    <td class="whitespace-nowrap px-4 py-3.5 align-top font-medium text-[#3B2A23]">
                                        {{ $service->category->name }}
                                    </td>

                                    {{-- DURASI --}}
                                    <td class="whitespace-nowrap px-4 py-3.5 align-top text-center text-[#3B2A23]">
                                        {{ $service->duration_minutes }} menit
                                    </td>

                                    {{-- MODEL HARGA --}}
                                    <td class="px-4 py-3.5 align-top text-center">
                                        @if ($service->pricing_type === 'custom')
                                            <span class="inline-flex whitespace-nowrap rounded-full border border-purple-200 bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                                                Harga Khusus
                                            </span>
                                        @else
                                            <span class="inline-flex whitespace-nowrap rounded-full border border-[#E8DCCB] bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#49372F]">
                                                Panjang Rambut
                                            </span>
                                        @endif
                                    </td>

                                    {{-- DAFTAR HARGA --}}
                                    <td class="px-4 py-3.5 align-top text-xs text-[#2E1F18]">

                                        @if ($service->pricing_type === 'custom')

                                            @foreach (['owner' => 'Owner', 'stylist' => 'Stylist'] as $tier => $label)

                                                @php
                                                    $price = $service->prices->first(function ($item) use ($tier) {
                                                        return $item->price_tier === $tier
                                                            && $item->hair_length === 'none';
                                                    });
                                                @endphp

                                                <div class="mb-2 last:mb-0">
                                                    <span class="font-semibold text-[#3B2A23]">
                                                        {{ $label }}:
                                                    </span>

                                                    <span class="font-semibold">
                                                        {{ $price ? 'Rp'.number_format((float) $price->price, 0, ',', '.') : '-' }}
                                                    </span>
                                                </div>

                                            @endforeach

                                        @else

                                            @foreach (['owner' => 'Owner', 'stylist' => 'Stylist'] as $tier => $label)

                                                <div class="mb-2 last:mb-0">
                                                    <p class="mb-1 font-semibold text-[#3B2A23]">
                                                        {{ $label }}
                                                    </p>

                                                    @foreach (['short' => 'Pendek', 'medium' => 'Sedang', 'long' => 'Panjang'] as $length => $lengthLabel)

                                                        @php
                                                            $price = $service->prices->first(function ($item) use ($tier, $length) {
                                                                return $item->price_tier === $tier
                                                                    && $item->hair_length === $length;
                                                            });
                                                        @endphp

                                                        <div class="flex justify-between gap-3 text-[#6E5A4F]">
                                                            <span>{{ $lengthLabel }}</span>

                                                            <span class="font-medium text-[#2E1F18]">
                                                                {{ $price ? 'Rp'.number_format((float) $price->price, 0, ',', '.') : '-' }}
                                                            </span>
                                                        </div>

                                                    @endforeach
                                                </div>

                                            @endforeach

                                        @endif

                                    </td>

                                    {{-- KOMISI --}}
                                    <td class="whitespace-nowrap px-4 py-3.5 align-top text-center">
                                        <span class="font-semibold text-[#49372F]">
                                            {{ number_format((float) $service->commission_value, 2, ',', '.') }}%
                                        </span>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="whitespace-nowrap px-4 py-3.5 align-top text-center">
                                        @if ($service->is_active)
                                            <span style="background-color: #DCFCE7; color: #166534;"
                                                  class="inline-flex items-center rounded-full border border-emerald-300 bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span style="background-color: #F3F4F6; color: #374151;"
                                                  class="inline-flex items-center rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-xs font-bold text-gray-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-4 py-3.5 align-top text-center">
                                        <div class="flex items-center justify-center gap-1.5">

                                            <a href="{{ route('services.show', $service) }}"
                                               style="background-color: #5B392B; color: #FFFFFF;"
                                               class="inline-flex items-center rounded-lg bg-[#5B392B] px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-[#43291F]">
                                                Detail
                                            </a>

                                            <a href="{{ route('services.edit', $service) }}"
                                               style="background-color: #1D4ED8; color: #FFFFFF;"
                                               class="inline-flex items-center rounded-lg bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-blue-800">
                                                Edit
                                            </a>

                                            {{-- AKTIF / NONAKTIF --}}
                                            <form action="{{ route('services.toggle-status', $service) }}"
                                                  method="POST"
                                                  class="inline-block">
                                                @csrf
                                                @method('PATCH')

                                                @if ($service->is_active)
                                                    <button type="submit"
                                                            style="background-color: #EA580C; color: #FFFFFF;"
                                                            onclick="return confirm('Yakin ingin menonaktifkan layanan ini?')"
                                                            class="inline-flex cursor-pointer items-center rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-orange-700">
                                                        Nonaktifkan
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            style="background-color: #16A34A; color: #FFFFFF;"
                                                            onclick="return confirm('Yakin ingin mengaktifkan layanan ini?')"
                                                            class="inline-flex cursor-pointer items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-emerald-700">
                                                        Aktifkan
                                                    </button>
                                                @endif
                                            </form>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('services.destroy', $service) }}"
                                                  method="POST"
                                                  class="inline-block">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="background-color: #991B1B; color: #FFFFFF;"
                                                        onclick="return confirm('Yakin ingin menghapus layanan ini secara permanen?')"
                                                        class="inline-flex cursor-pointer items-center rounded-lg bg-rose-800 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-rose-900">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="mb-2 text-3xl">✂️</div>

                                        <p class="text-base font-semibold text-[#3B2A23]">
                                            Belum ada layanan
                                        </p>

                                        <p class="mt-1 text-sm text-[#6E5A4F]">
                                            Silakan tambahkan layanan pertama Gween Salon.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($services->hasPages())
                    <div class="border-t border-[#EDE4DA] bg-[#FCF9F6] px-5 py-3">
                        {{ $services->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
