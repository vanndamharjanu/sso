<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'email_verified_at',
        'password',
        'avatar_url',
        'status',
        'is_admin',
        'must_change_password',
        'password_changed_at',
        'last_login_at',
        'merged_into_user_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_admin' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function identifiers(): HasMany
    {
        return $this->hasMany(UserIdentifier::class);
    }

    public function affiliations(): HasMany
    {
        return $this->hasMany(UserAffiliation::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuthAuditLog::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->merged_into_user_id === null;
    }

    public function primaryIdentifier(string $type): ?string
    {
        $identifiers = $this->relationLoaded('identifiers')
            ? $this->identifiers
            : $this->identifiers()->get();

        $primary = $identifiers
            ->where('type', $type)
            ->where('status', UserIdentifier::STATUS_ACTIVE)
            ->sortByDesc('is_primary')
            ->first();

        return $primary?->value;
    }

    public function primaryNip(): ?string
    {
        return $this->primaryIdentifier(UserIdentifier::TYPE_NIP)
            ?? $this->primaryIdentifier(UserIdentifier::TYPE_NUP);
    }

    public function primaryNim(): ?string
    {
        return $this->primaryIdentifier(UserIdentifier::TYPE_NIM);
    }

    public function activeAffiliationTypes(): array
    {
        $affiliations = $this->relationLoaded('affiliations')
            ? $this->affiliations
            : $this->affiliations()->get();

        return $affiliations
            ->filter(fn (UserAffiliation $aff) => $aff->isEligibleForAccess())
            ->pluck('affiliation_type')
            ->unique()
            ->values()
            ->all();
    }

    public function activeAffiliation(string $type): ?UserAffiliation
    {
        $affiliations = $this->relationLoaded('affiliations')
            ? $this->affiliations
            : $this->affiliations()->get();

        return $affiliations
            ->where('affiliation_type', $type)
            ->first(fn (UserAffiliation $aff) => $aff->isEligibleForAccess());
    }

    public function toUserInfoClaims(): array
    {
        $this->loadMissing(['identifiers', 'affiliations']);

        $pegawaiAff = $this->activeAffiliation(UserAffiliation::TYPE_PEGAWAI);
        $mahasiswaAff = $this->activeAffiliation(UserAffiliation::TYPE_MAHASISWA);

        return [
            'sub' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'nip' => $this->primaryNip(),
            'nim' => $this->primaryNim(),
            'avatar_url' => $this->avatar_url,
            'is_active' => $this->isActive(),
            'affiliations' => $this->activeAffiliationTypes(),
            'pegawai' => $pegawaiAff ? [
                'status' => $pegawaiAff->sub_type,
                'affiliation_status' => $pegawaiAff->status,
                'nip' => $pegawaiAff->identifier_value ?: $this->primaryNip(),
                'unit_code' => $pegawaiAff->unit_code,
                'unit_name' => $pegawaiAff->unit_name,
                'position_title' => $pegawaiAff->position_title,
                'metadata' => $pegawaiAff->metadata ?? [],
            ] : null,
            'mahasiswa' => $mahasiswaAff ? [
                'jenjang' => $mahasiswaAff->sub_type,
                'affiliation_status' => $mahasiswaAff->status,
                'nim' => $mahasiswaAff->identifier_value ?: $this->primaryNim(),
                'unit_code' => $mahasiswaAff->unit_code,
                'unit_name' => $mahasiswaAff->unit_name,
                'prodi' => $mahasiswaAff->position_title,
                'metadata' => $mahasiswaAff->metadata ?? [],
            ] : null,
        ];
    }
}
