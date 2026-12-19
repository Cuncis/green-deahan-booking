<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_halaman_auth_memakai_bahasa_indonesia(): void
    {
        $this->get('/forgot-password')->assertOk()->assertSee('Lupa Kata Sandi')->assertSee('Kirim Link Reset')->assertDontSee('Email Password Reset Link');
        $this->get('/reset-password/token-contoh')->assertOk()->assertSeeInOrder(['Kata sandi', 'Ulangi kata sandi', 'Simpan Kata Sandi Baru']);
    }

    public function test_halaman_auth_memakai_kartu_bergaya_login(): void
    {
        $halaman = [
            '/forgot-password' => ['Lupa Kata Sandi', 'Atur ulang kata sandi', 'Kirim Link Reset'],
            '/reset-password/token-contoh' => ['Kata Sandi Baru', 'Buat kata sandi baru', 'Simpan Kata Sandi Baru'],
        ];

        foreach ($halaman as $url => $urutan) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-tema="duralux"', false)
                ->assertSeeInOrder($urutan)
                ->assertSee('mt-8 h-12 w-full', false);
        }
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_pesan_lupa_kata_sandi_berbahasa_indonesia(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status', 'Link untuk mengganti kata sandi sudah kami kirim ke email kamu.');

        $this->from('/forgot-password')->post('/forgot-password', ['email' => 'tidak-ada@contoh.test'])
            ->assertSessionHasErrors(['email' => 'Kami tidak menemukan akun dengan email tersebut.']);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
