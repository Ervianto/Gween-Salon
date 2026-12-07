<x-app-layout>
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-[#3B2A23]">Pengaturan Sistem</h1>
        <p class="text-sm text-gray-500 mt-1">
            Kelola identitas salon dan informasi yang ditampilkan pada struk transaksi.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-[#E8DED4] p-6 space-y-6">

        @csrf
        @method('PUT')

        <div>
            <h2 class="font-semibold text-[#3B2A23]">Identitas Salon</h2>
            <p class="text-xs text-gray-500 mt-1">Informasi utama salon.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium mb-2">Nama Salon *</label>
                <input type="text" name="salon_name"
                    value="{{ old('salon_name', $settings->salon_name) }}"
                    required
                    class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tagline</label>
                <input type="text" name="tagline"
                    value="{{ old('tagline', $settings->tagline) }}"
                    class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nomor Telepon</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $settings->phone) }}"
                    class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $settings->email) }}"
                    class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Alamat Salon</label>
                <textarea name="address" rows="3"
                    class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">{{ old('address', $settings->address) }}</textarea>
            </div>

        </div>

        <hr class="border-gray-100">

        
        <div>
            <h2 class="font-semibold text-[#3B2A23]">Logo Salon</h2>

            <div class="mt-4 flex items-center gap-5">
                <img
                    id="logoPreview"
                    src="{{ $settings->logo ? asset('storage/' . $settings->logo) : asset('images/Logo Gween.png') }}"
                    alt="Preview Logo Salon"
                    class="h-24 w-24 rounded-xl border border-gray-200 bg-white p-2 object-contain"
                >

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Pilih Logo Baru
                    </label>

                    <input
                        type="file"
                        name="logo"
                        id="logoInput"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-sm text-gray-600
                        file:mr-4 file:rounded-lg file:border-0
                        file:bg-[#49372F] file:px-4 file:py-2
                        file:text-white hover:file:bg-[#5B392B]"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
                    </p>
                </div>
            </div>
        </div>

        @push('scripts')
        <script>
            document.getElementById('logoInput')?.addEventListener('change', function (event) {
                const file = event.target.files[0];

                if (file) {
                    document.getElementById('logoPreview').src =
                        URL.createObjectURL(file);
                }
            });
        </script>
        @endpush

        <hr class="border-gray-100">

        <div>
            <h2 class="font-semibold text-[#3B2A23]">Struk Transaksi</h2>
            <label class="block text-sm font-medium mt-4 mb-2">
                Pesan Penutup Struk
            </label>
            <textarea name="receipt_footer" rows="3"
                placeholder="Terima kasih telah memilih layanan kami."
                class="w-full rounded-xl border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">{{ old('receipt_footer', $settings->receipt_footer) }}</textarea>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100">
            <button type="submit"
                class="rounded-xl bg-[#49372F] px-6 py-3 text-sm font-semibold text-white hover:bg-[#5B392B]">
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>
</x-app-layout>
