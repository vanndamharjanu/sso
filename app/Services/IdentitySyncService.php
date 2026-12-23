<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAffiliation;
use App\Models\UserIdentifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class IdentitySyncService
{
    /**
     * Sinkronisasi satu identitas dari sistem sumber (SIM-OKH / SIAKAD).
     * Tahan terhadap perubahan NIP/status (Non-ASN -> PPPK -> PNS) dan dual role (pegawai + mahasiswa).
     */
    public function syncFromSource(string $sourceSystem, string $affiliationType, array $data): array
    {
        return DB::transaction(function () use ($sourceSystem, $affiliationType, $data): array {
            $sourceRecordId = trim((string) ($data['source_record_id'] ?? ''));
            $primaryCode = UserIdentifier::normalize((string) ($data['nip'] ?? $data['nim'] ?? ''));
            $primaryCodeType = $affiliationType === UserAffiliation::TYPE_MAHASISWA
                ? UserIdentifier::TYPE_NIM
                : UserIdentifier::TYPE_NIP;

            $email = isset($data['email']) && trim((string) $data['email']) !== ''
                ? mb_strtolower(trim((string) $data['email']))
                : null;
            $nikRaw = isset($data['nik']) ? preg_replace('/\D+/', '', (string) $data['nik']) : '';
            $nikHash = strlen((string) $nikRaw) >= 12 ? UserIdentifier::hashNik((string) $nikRaw) : null;
            $googleId = isset($data['google_id']) && trim((string) $data['google_id']) !== ''
                ? trim((string) $data['google_id'])
                : null;

            $user = $this->resolveExistingUser(
                $sourceSystem,
                $sourceRecordId,
                $affiliationType,
                $primaryCodeType,
                $primaryCode,
                $nikHash,
                $googleId,
                $email,
            );

            $created = false;
            if (! $user) {
                $user = new User();
                $created = true;
            }

            $user->name = trim((string) $data['name']);
            if ($email !== null) {
                $emailTaken = User::where('email', $email)
                    ->when($user->exists, fn ($q) => $q->where('id', '!=', $user->id))
                    ->exists();
                if (! $emailTaken) {
                    $user->email = $email;
                }
            }

            if (array_key_exists('is_active', $data)) {
                $user->status = $data['is_active'] ? User::STATUS_ACTIVE : User::STATUS_INACTIVE;
            }

            if (array_key_exists('is_admin', $data) && $affiliationType === UserAffiliation::TYPE_PEGAWAI) {
                $user->is_admin = (bool) $data['is_admin'];
            }

            if (array_key_exists('must_change_password', $data)) {
                $user->must_change_password = (bool) $data['must_change_password'];
            }

            // Terima bcrypt hash langsung dari SIM-OKH saat migrasi awal tanpa re-hash.
            if (! empty($data['password_hash']) && str_starts_with((string) $data['password_hash'], '$2')) {
                if ($created || empty($user->password)) {
                    $user->password = (string) $data['password_hash'];
                }
            } elseif (! empty($data['password_plain']) && ($created || empty($user->password))) {
                $user->password = Hash::make((string) $data['password_plain']);
            }

            $user->save();

            // 1. Kelola identifier utama (NIP / NIM) dan simpan riwayat lama sebagai historical
            if ($primaryCode !== '') {
                $this->upsertPrimaryIdentifier(
                    $user,
                    $primaryCodeType,
                    $primaryCode,
                    $sourceSystem,
                    $sourceRecordId,
                    true,
                );
            }

            // 2. Identifier tambahan: NIDN, NIK hash (untuk deduplikasi dual role), Google ID
            if (! empty($data['nidn'])) {
                $this->upsertSecondaryIdentifier(
                    $user,
                    UserIdentifier::TYPE_NIDN,
                    UserIdentifier::normalize((string) $data['nidn']),
                    $sourceSystem,
                    $sourceRecordId,
                    false,
                );
            }

            if ($nikHash !== null) {
                $this->upsertSecondaryIdentifier(
                    $user,
                    UserIdentifier::TYPE_NIK_HASH,
                    $nikHash,
                    $sourceSystem,
                    $sourceRecordId,
                    false,
                );
            }

            if ($googleId !== null) {
                $this->upsertSecondaryIdentifier(
                    $user,
                    UserIdentifier::TYPE_GOOGLE_ID,
                    $googleId,
                    'google',
                    $sourceRecordId ?: null,
                    true,
                );
            }

            // 3. Upsert afiliasi (idempotent per source_system + source_record_id + affiliation_type)
            $aff = $data['affiliation'] ?? [];
            $affKey = [
                'source_system' => $sourceSystem,
                'source_record_id' => $sourceRecordId !== '' ? $sourceRecordId : $primaryCode,
                'affiliation_type' => $affiliationType,
            ];

            UserAffiliation::updateOrCreate($affKey, [
                'user_id' => $user->id,
                'sub_type' => $aff['sub_type'] ?? null,
                'status' => $aff['status'] ?? 'active',
                'identifier_value' => $aff['identifier_value'] ?? ($primaryCode !== '' ? $primaryCode : null),
                'unit_code' => $aff['unit_code'] ?? null,
                'unit_name' => $aff['unit_name'] ?? null,
                'position_title' => $aff['position_title'] ?? null,
                'metadata' => $aff['metadata'] ?? null,
                'synced_at' => now(),
            ]);

            return [
                'created' => $created,
                'user' => $user->fresh(['identifiers', 'affiliations']),
            ];
        });
    }

    private function resolveExistingUser(
        string $sourceSystem,
        string $sourceRecordId,
        string $affiliationType,
        string $primaryCodeType,
        string $primaryCode,
        ?string $nikHash,
        ?string $googleId,
        ?string $email,
    ): ?User {
        // Prioritas 1: Cocokkan lewat source_system + source_record_id (paling akurat saat NIP berubah)
        if ($sourceRecordId !== '') {
            $aff = UserAffiliation::where('source_system', $sourceSystem)
                ->where('source_record_id', $sourceRecordId)
                ->where('affiliation_type', $affiliationType)
                ->first();
            if ($aff && $aff->user) {
                return $aff->user;
            }
        }

        // Prioritas 2: Cocokkan lewat NIP / NIM di user_identifiers
        if ($primaryCode !== '') {
            $idRow = UserIdentifier::where('type', $primaryCodeType)
                ->where('value', $primaryCode)
                ->first();
            if ($idRow && $idRow->user) {
                return $idRow->user;
            }
        }

        // Prioritas 3: Cocokkan lewat NIK hash (jembatan dual role Pegawai + Mahasiswa)
        if ($nikHash !== null) {
            $nikRow = UserIdentifier::where('type', UserIdentifier::TYPE_NIK_HASH)
                ->where('value', $nikHash)
                ->first();
            if ($nikRow && $nikRow->user) {
                return $nikRow->user;
            }
        }

        // Prioritas 4: Cocokkan lewat Google ID
        if ($googleId !== null) {
            $googleRow = UserIdentifier::where('type', UserIdentifier::TYPE_GOOGLE_ID)
                ->where('value', $googleId)
                ->first();
            if ($googleRow && $googleRow->user) {
                return $googleRow->user;
            }
        }

        // Prioritas 5: Cocokkan lewat email terverifikasi jika cocok unik
        if ($email !== null) {
            return User::where('email', $email)->first();
        }

        return null;
    }

    private function upsertPrimaryIdentifier(
        User $user,
        string $type,
        string $value,
        string $sourceSystem,
        string $sourceRecordId,
        bool $allowLogin,
    ): void {
        // Tandai identifier aktif lama (misal NIP lama sebelum diangkat PPPK) sebagai historical
        UserIdentifier::where('user_id', $user->id)
            ->where('type', $type)
            ->where('value', '!=', $value)
            ->where('status', UserIdentifier::STATUS_ACTIVE)
            ->update([
                'is_primary' => false,
                'status' => UserIdentifier::STATUS_HISTORICAL,
            ]);

        $existing = UserIdentifier::where('type', $type)->where('value', $value)->first();
        if ($existing && $existing->user_id !== $user->id) {
            throw new \RuntimeException("Identifier {$type} {$value} sudah dimiliki oleh akun SSO lain.");
        }

        UserIdentifier::updateOrCreate(
            ['type' => $type, 'value' => $value],
            [
                'user_id' => $user->id,
                'is_primary' => true,
                'is_login_allowed' => $allowLogin,
                'status' => UserIdentifier::STATUS_ACTIVE,
                'source_system' => $sourceSystem,
                'source_record_id' => $sourceRecordId !== '' ? $sourceRecordId : null,
                'verified_at' => now(),
            ],
        );
    }

    private function upsertSecondaryIdentifier(
        User $user,
        string $type,
        string $value,
        string $sourceSystem,
        ?string $sourceRecordId,
        bool $allowLogin,
    ): void {
        $existing = UserIdentifier::where('type', $type)->where('value', $value)->first();
        if ($existing && $existing->user_id !== $user->id) {
            return;
        }

        UserIdentifier::updateOrCreate(
            ['type' => $type, 'value' => $value],
            [
                'user_id' => $user->id,
                'is_primary' => true,
                'is_login_allowed' => $allowLogin,
                'status' => UserIdentifier::STATUS_ACTIVE,
                'source_system' => $sourceSystem,
                'source_record_id' => $sourceRecordId,
                'verified_at' => now(),
            ],
        );
    }
}
