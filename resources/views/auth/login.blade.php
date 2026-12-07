
<x-guest-layout>

    {{-- STATUS LOGIN --}}
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        {{-- USERNAME --}}
        <div>
            <label for="username" class="block text-sm font-semibold text-[#49372F]">
                Username
            </label>

            <input
                id="username"
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan username"
                class="block mt-2 w-full rounded-xl border-[#E5D9CE] bg-[#FCFAF7] text-sm text-[#3B2A23] placeholder-[#B5A79B] focus:border-[#A88769] focus:ring-[#A88769] py-3 px-4"
            >

            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>
        {{-- PASSWORD --}}
        <div class="mt-5">
            <label for="password" class="block text-sm font-semibold text-[#49372F]">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                class="block mt-2 w-full rounded-xl border-[#E5D9CE] bg-[#FCFAF7] text-sm text-[#3B2A23] placeholder-[#B5A79B] focus:border-[#A88769] focus:ring-[#A88769] py-3 px-4"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- REMEMBER ME --}}
        <div class="mt-5 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-[#D8C9BB] text-[#49372F] shadow-sm focus:ring-[#A88769]"
                >

                <span class="text-sm text-[#8B7B70]">
                    Ingat saya
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-xs font-semibold text-[#8B6D55] hover:text-[#3B2A23] transition"
                >
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- TOMBOL LOGIN --}}
        <div class="mt-7">
            <button
                type="submit"
                class="w-full flex justify-center items-center rounded-xl bg-[#49372F] hover:bg-[#3B2A23] text-white font-semibold text-sm py-3.5 px-4 shadow-lg shadow-[#49372F]/15 transition duration-200"
            >
                Masuk ke Dashboard
                <span class="ml-2">→</span>
            </button>
        </div>

    </form>

</x-guest-layout>
