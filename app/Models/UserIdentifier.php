<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserIdentifier extends Model
{
    public const TYPE_NIP = 'nip';
    public const TYPE_NUP = 'nup';
    public const TYPE_NIDN = 'nidn';
    public const TYPE_NIM = 'nim';
    public const TYPE_NIK_HASH = 'nik_hash';
    public const TYPE_GOOGLE_ID = 'google_id';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_HISTORICAL = 'historical';
    public const STATUS_REVOKED = 'revoked';

    protected $fillable = [
        'user_id',
        'type',
        'value',
        'is_primary',
        'is_login_allowed',
        'status',
        'source_system',
        'source_record_id',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'is_login_allowed' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function normalize(string $value): string
    {
        return preg_replace('/\s+/', '', trim($value)) ?? '';
    }

    public static function hashNik(string $nik): string
    {
        $digits = preg_replace('/\D+/', '', $nik) ?? '';

        return hash_hmac('sha256', $digits, (string) config('app.key'));
    }
}
