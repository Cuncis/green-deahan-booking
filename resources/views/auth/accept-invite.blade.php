<x-guest-layout>
    <x-auth-judul judul="Terima Undangan" sub="Kamu diundang bergabung">Kamu diundang untuk bergabung sebagai <strong class="text-ink">{{ ucfirst($invitation->role) }}</strong>. Lengkapi data di bawah untuk membuat akun.</x-auth-judul>

    <form method="POST" action="{{ route('invite.accept', $token) }}" class="mt-6 pt-2">
        @csrf

        <!-- Email (terisi otomatis dari undangan, tidak bisa diubah) -->
        <div>
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="mt-1.5 block h-11 w-full !bg-accent text-ink-soft" type="email" value="{{ $invitation->email }}" disabled readonly />
        </div>

        <!-- Name -->
        <div class="mt-5">
            <x-input-label for="name" :value="'Nama'" />
            <x-text-input id="name" class="mt-1.5 block h-11 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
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
            Terima Undangan
        </x-primary-button>
    </form>
</x-guest-layout>
