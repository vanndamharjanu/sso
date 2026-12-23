<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAffiliation extends Model
{
    public const TYPE_PEGAWAI = 'pegawai';
    public const TYPE_MAHASISWA = 'mahasiswa';
    public const TYPE_ALUMNI = 'alumni';
    public const TYPE_EKSTERNAL = 'eksternal';

    public const ALLOWED_TYPES = [
        self::TYPE_PEGAWAI,
        self::TYPE_MAHASISWA,
        self::TYPE_ALUMNI,
        self::TYPE_EKSTERNAL,
    ];

    public const ELIGIBLE_ACCESS_STATUSES = ['active', 'leave'];

    protected $fillable = [
        'user_id',
        'affiliation_type',
        'sub_type',
        'status',
        'identifier_value',
        'unit_code',
        'unit_name',
        'position_title',
        'source_system',
        'source_record_id',
        'metadata',
        'started_at',
        'ended_at',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'started_at' => 'date',
            'ended_at' => 'date',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isEligibleForAccess(): bool
    {
        return in_array($this->status, self::ELIGIBLE_ACCESS_STATUSES, true);
    }
}
