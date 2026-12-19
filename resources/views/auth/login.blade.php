<x-guest-layout>
    <x-auth-judul judul="Masuk" sub="Masuk ke akun admin">Kelola booking, jadwal, dan lapangan kamu dari satu tempat.</x-auth-judul>

    <!-- Session Status -->
    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 pt-2">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="mt-1.5 block h-11 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="'Kata sandi'" />

            <div class="relative" x-data="{ show: false }">
                <x-text-input id="password" class="mt-1.5 block h-11 w-full pe-11"
                                x-bind:type="show ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <button type="button" x-on:click="show = !show"
                        class="absolute inset-y-0 end-0 mt-1.5 flex w-11 items-center justify-center rounded-e-[5px] text-ink-soft hover:text-ink focus:outline-none focus-visible:text-primary"
                        x-bind:aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                    <span x-show="!show"><x-icon name="eye" size="18" /></span>
                    <span x-show="show" x-cloak><x-icon name="eye-off" size="18" /></span>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me + forgot password -->
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex min-h-10 cursor-pointer items-center">
                <input id="remember_me" type="checkbox" class="size-4 rounded-[3px] border-border text-primary focus:ring-primary" name="remember">
                <span class="ms-2 text-[13px] text-ink-mid">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="inline-flex min-h-10 items-center text-xs font-semibold text-primary hover:underline focus:outline-none focus-visible:underline" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-primary-button class="mt-8 h-12 w-full">
            Masuk
        </x-primary-button>
    </form>
</x-guest-layout>
