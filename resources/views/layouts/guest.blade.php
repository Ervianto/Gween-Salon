
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Gween Hair & Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8F5F0] text-[#3B2A23]">

    <main class="min-h-screen grid lg:grid-cols-2">

        {{-- PANEL KIRI --}}
        <section class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#3B2A23] p-12 xl:p-16">

            <div class="absolute inset-0">
                <img
                    src="{{ asset('images/Logo Gween.PNG') }}"
                    alt=""
                    class="absolute inset-0 w-full h-full object-cover opacity-[0.08]"
                >
                <div class="absolute inset-0 bg-gradient-to-br from-[#3B2A23]/95 via-[#3B2A23]/85 to-[#211711]/95"></div>
            </div>

            <div class="relative z-10">
                <img
                    src="{{ asset('images/Logo Gween.PNG') }}"
                    alt="Gween Salon"
                    class="w-32 h-auto object-contain brightness-0 invert"
                >
            </div>

            <div class="relative z-10 max-w-xl">
                <p class="text-sm tracking-[0.35em] uppercase text-[#D8BFA5] mb-5">
                    Welcome to Gween
                </p>

                <h1 class="text-4xl xl:text-5xl font-semibold leading-tight text-white">
                    Beauty begins with
                    <span class="text-[#D8BFA5]">confidence.</span>
                </h1>

                <p class="mt-6 text-base leading-8 text-[#E8DCCB]/80 max-w-md">
                    Kelola salon dengan lebih mudah, profesional, dan terorganisir.
                    Hadirkan pengalaman terbaik untuk setiap pelanggan.
                </p>

                <div class="mt-10 w-20 h-[2px] bg-[#D8BFA5]"></div>

                <p class="mt-5 text-sm tracking-widest text-[#E8DCCB]/70">
                    BEAUTY, CARE & CONFIDENCE
                </p>
            </div>

            <div class="relative z-10 text-xs text-[#E8DCCB]/50">
                © {{ date('Y') }} Gween Hair & Beauty Studio. All rights reserved.
            </div>
        </section>


        {{-- PANEL KANAN --}}
        <section class="flex items-center justify-center px-6 py-12 sm:px-10 lg:px-14">

            <div class="w-full max-w-md">

                {{-- LOGO MOBILE --}}
                <div class="lg:hidden flex justify-center mb-8">
                    <img
                        src="{{ asset('images/Logo Gween.PNG') }}"
                        alt="Gween Salon"
                        class="w-36 h-auto object-contain"
                    >
                </div>

                <div class="mb-10">
                    <p class="text-xs font-semibold tracking-[0.3em] uppercase text-[#A88769]">
                        Gween Hair & Beauty Studio
                    </p>

                    <h2 class="mt-3 text-3xl font-semibold text-[#3B2A23]">
                        Selamat Datang
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-[#8B7B70]">
                        Silakan masuk menggunakan akun Anda untuk melanjutkan.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-[0_15px_50px_rgba(59,42,35,0.06)] p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-xs text-[#A99A8D]">
                    Beauty, Care & Confidence
                </p>

            </div>
        </section>

    </main>

</body>
</html>
