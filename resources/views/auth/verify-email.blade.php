<x-guest-layout>
    <x-auth-judul judul="Verifikasi Email" sub="Cek kotak masuk email kamu">Terima kasih sudah mendaftar! Sebelum mulai, klik link verifikasi yang baru kami kirim. Kalau emailnya belum masuk, kami bisa kirim ulang.</x-auth-judul>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-[5px] bg-green-pale px-3 py-2 font-medium text-sm text-green">
            Link verifikasi baru sudah dikirim ke email yang kamu daftarkan.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mt-8">
        @csrf

        <x-primary-button class="h-12 w-full">
            Kirim Ulang Email Verifikasi
        </x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf

        <button type="submit" class="inline-flex min-h-10 items-center text-[13px] font-semibold text-primary hover:underline rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            Keluar
        </button>
    </form>
</x-guest-layout>
