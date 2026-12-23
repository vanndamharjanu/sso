<?php

namespace Tests\Feature;

use App\Mail\OtpResetPasswordMail;
use App\Models\UserAffiliation;
use App\Services\IdentitySyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ForgotPasswordOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_otp_forgot_password_flow_resets_password_and_allows_login(): void
    {
        Mail::fake();

        $sync = app(IdentitySyncService::class);
        $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:301',
            'name' => 'Pegawai Reset',
            'nip' => '199003032020121003',
            'email' => 'reset@uinsaizu.ac.id',
            'password_plain' => 'SandiLama2026!',
            'is_active' => true,
        ]);

        // 1. Minta OTP
        $this->post('/lupa-password', ['email' => 'reset@uinsaizu.ac.id'])
            ->assertRedirect(route('password.otp.form'));

        $sentOtp = null;
        Mail::assertSent(OtpResetPasswordMail::class, function (OtpResetPasswordMail $mail) use (&$sentOtp): bool {
            $sentOtp = $mail->otpCode;

            return $mail->hasTo('reset@uinsaizu.ac.id') && strlen($mail->otpCode) === 6;
        });

        $this->assertNotNull($sentOtp);

        // 2. Verifikasi OTP
        $this->post('/lupa-password/verifikasi', ['otp' => $sentOtp])
            ->assertRedirect(route('password.reset.form'));

        // 3. Tolak jika sandi baru sama dengan NIP
        $this->post('/lupa-password/reset', [
            'password' => '199003032020121003',
            'password_confirmation' => '199003032020121003',
        ])->assertSessionHasErrors('password');

        // 4. Simpan sandi baru yang valid
        $this->post('/lupa-password/reset', [
            'password' => 'SandiBaruKuat99!',
            'password_confirmation' => 'SandiBaruKuat99!',
        ])->assertRedirect(route('login'));

        // 5. Login dengan sandi baru berhasil
        $this->post('/login', [
            'nip' => '199003032020121003',
            'password' => 'SandiBaruKuat99!',
        ])->assertRedirect(route('portal.index'));
    }

    public function test_unregistered_email_is_rejected_without_sending_mail(): void
    {
        Mail::fake();

        $this->from('/lupa-password')
            ->post('/lupa-password', ['email' => 'tidakada@uinsaizu.ac.id'])
            ->assertRedirect('/lupa-password')
            ->assertSessionHasErrors('email');

        Mail::assertNothingSent();
    }

    public function test_five_wrong_otp_attempts_invalidate_otp(): void
    {
        Mail::fake();

        app(IdentitySyncService::class)->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:302',
            'name' => 'Pegawai Lockout',
            'nip' => '199004042020121004',
            'email' => 'lockout@uinsaizu.ac.id',
            'password_plain' => 'SandiLama2026!',
            'is_active' => true,
        ]);

        $this->post('/lupa-password', ['email' => 'lockout@uinsaizu.ac.id'])
            ->assertRedirect(route('password.otp.form'));

        for ($i = 1; $i <= 4; $i++) {
            $this->post('/lupa-password/verifikasi', ['otp' => '000000'])
                ->assertSessionHasErrors('otp');
        }

        // Percobaan ke-5 menghanguskan OTP dan mengembalikan ke /lupa-password
        $this->post('/lupa-password/verifikasi', ['otp' => '000000'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }
}
