<x-guest-layout>
    <x-auth-judul judul="Lupa Kata Sandi" sub="Atur ulang kata sandi">Tidak masalah. Masukkan email kamu, nanti kami kirim link untuk membuat kata sandi baru.</x-auth-judul>

    <!-- Session Status -->
    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 pt-2">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="mt-1.5 block h-11 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="mt-8 h-12 w-full">
            Kirim Link Reset
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-[13px] text-ink-soft">
        Sudah ingat kata sandi?
        <a class="font-semibold text-primary hover:underline focus:outline-none focus-visible:underline" href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
