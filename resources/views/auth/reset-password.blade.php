<x-guest-layout>
    <x-auth-judul judul="Kata Sandi Baru" sub="Buat kata sandi baru">Pakai minimal 8 karakter yang mudah kamu ingat tapi sulit ditebak orang lain.</x-auth-judul>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 pt-2">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="mt-1.5 block h-11 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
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
            Simpan Kata Sandi Baru
        </x-primary-button>
    </form>
</x-guest-layout>
