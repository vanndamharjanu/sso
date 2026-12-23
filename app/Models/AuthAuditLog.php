<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class AuthAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'oauth_client_id',
        'event',
        'identifier_used',
        'ip_address',
        'user_agent',
        'context',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(OAuthClient::class, 'oauth_client_id');
    }

    public static function eventLabels(): array
    {
        return [
            'login_success' => 'Masuk berhasil',
            'login_failed' => 'Percobaan masuk gagal',
            'login_blocked' => 'Akun diblokir saat masuk',
            'login_rate_limited' => 'Batas percobaan masuk tercapai',
            'login_google_unmatched' => 'Email Google belum terdaftar',
            'oauth_authorized' => 'Masuk ke aplikasi',
            'affiliation_denied' => 'Akses aplikasi dibatasi',
            'logout' => 'Keluar dari sesi',
            'sso_logout' => 'Keluar terpusat dari SSO',
            'password_changed' => 'Kata sandi diperbarui',
            'password_otp_requested' => 'Permintaan OTP reset sandi',
            'password_reset_self' => 'Reset kata sandi mandiri (OTP)',
            'password_reset_by_admin' => 'Kata sandi direset admin',
            'user_suspended' => 'Akun ditangguhkan',
            'user_activated' => 'Akun diaktifkan kembali',
        ];
    }

    public function eventLabel(): string
    {
        return self::eventLabels()[$this->event]
            ?? ucfirst(str_replace('_', ' ', (string) $this->event));
    }

    public static function record(
        string $event,
        ?User $user = null,
        ?string $identifierUsed = null,
        ?string $clientId = null,
        array $context = [],
        ?Request $request = null,
    ): self {
        $req = $request ?? request();

        return self::create([
            'user_id' => $user?->id,
            'oauth_client_id' => $clientId,
            'event' => $event,
            'identifier_used' => $identifierUsed,
            'ip_address' => $req?->ip(),
            'user_agent' => $req ? substr((string) $req->userAgent(), 0, 255) : null,
            'context' => empty($context) ? null : $context,
            'created_at' => now(),
        ]);
    }
}
