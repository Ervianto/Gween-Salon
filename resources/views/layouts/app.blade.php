<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gween Salon') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CUSTOM PAGE STYLES --}}
    @stack('styles')
</head>

<body class="font-sans antialiased bg-[#F8F5F0]">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('layouts.navigation')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 min-w-0">

            {{-- TOPBAR --}}
            <header class="h-20 bg-white border-b border-[#EDE5DC]
                           flex items-center justify-between px-6 lg:px-10">

                <div>
                    <h2 class="text-lg font-bold text-[#49372F]">
                        Gween Salon
                    </h2>
                    <p class="text-xs text-gray-400">
                        Salon Management System
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-[#49372F]">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-gray-400 capitalize">
                            {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                        </p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-[#E8DCCB]
                                flex items-center justify-center
                                text-[#49372F] font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="text-sm text-red-500 hover:text-red-700">
                            Logout
                        </button>
                    </form>

                </div>

            </header>

            {{-- PAGE HEADER --}}
            @isset($header)
                <div class="px-6 lg:px-10 pt-6">
                    {{ $header }}
                </div>
            @endisset

            {{-- PAGE CONTENT --}}
            <main class="p-6 lg:p-10">
                {{ $slot }}
            </main>

        </div>

    </div>
    @stack('scripts')
</body>
</html>