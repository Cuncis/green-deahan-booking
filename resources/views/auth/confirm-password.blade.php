<x-guest-layout>
    <x-auth-judul judul="Konfirmasi" sub="Masukkan kata sandi kamu">Ini area yang dilindungi. Masukkan kata sandi kamu dulu untuk melanjutkan.</x-auth-judul>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 pt-2">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="'Kata sandi'" />
            <x-text-input id="password" class="mt-1.5 block h-11 w-full" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="mt-8 h-12 w-full">
            Lanjutkan
        </x-primary-button>
    </form>
</x-guest-layout>
