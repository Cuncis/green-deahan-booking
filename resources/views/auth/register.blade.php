<x-guest-layout>
    <x-auth-judul judul="Daftar" sub="Buat akun baru">Isi data di bawah ini untuk mulai memakai Green Deahan Sport.</x-auth-judul>

    <form method="POST" action="{{ route('register') }}" class="mt-6 pt-2">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="'Nama'" />
            <x-text-input id="name" class="mt-1.5 block h-11 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-5">
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="mt-1.5 block h-11 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="'Kata sandi'" />
            <x-text-input id="password" class="mt-1.5 block h-11 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="'Ulangi kata sandi'" />
            <x-text-input id="password_confirmation" class="mt-1.5 block h-11 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="mt-8 h-12 w-full">
            Daftar
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-[13px] text-ink-soft">
        Sudah punya akun?
        <a class="font-semibold text-primary hover:underline focus:outline-none focus-visible:underline" href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
