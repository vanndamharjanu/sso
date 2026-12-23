<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAffiliation;
use App\Services\IdentitySyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function __construct(private readonly IdentitySyncService $syncService) {}

    public function syncPegawai(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'source_record_id' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:50'],
            'nidn' => ['nullable', 'string', 'max:50'],
            'nik' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'google_id' => ['nullable', 'string', 'max:191'],
            'password_hash' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'is_admin' => ['sometimes', 'boolean'],
            'must_change_password' => ['sometimes', 'boolean'],
            'affiliation' => ['sometimes', 'array'],
            'affiliation.sub_type' => ['nullable', 'string', 'max:40'],
            'affiliation.status' => ['nullable', 'in:active,leave,retired,resigned,suspended,inactive'],
            'affiliation.identifier_value' => ['nullable', 'string', 'max:100'],
            'affiliation.unit_code' => ['nullable', 'string', 'max:50'],
            'affiliation.unit_name' => ['nullable', 'string', 'max:191'],
            'affiliation.position_title' => ['nullable', 'string', 'max:191'],
            'affiliation.metadata' => ['nullable', 'array'],
        ]);

        $result = $this->syncService->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, $validated);

        return response()->json([
            'status' => $result['created'] ? 'created' : 'updated',
            'sso_uuid' => $result['user']->uuid,
            'nip' => $result['user']->primaryNip(),
            'affiliations' => $result['user']->activeAffiliationTypes(),
        ]);
    }

    public function syncMahasiswa(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'source_record_id' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50'],
            'nik' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'google_id' => ['nullable', 'string', 'max:191'],
            'password_hash' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'affiliation' => ['sometimes', 'array'],
            'affiliation.sub_type' => ['nullable', 'string', 'max:40'],
            'affiliation.status' => ['nullable', 'in:active,leave,graduated,suspended,inactive'],
            'affiliation.identifier_value' => ['nullable', 'string', 'max:100'],
            'affiliation.unit_code' => ['nullable', 'string', 'max:50'],
            'affiliation.unit_name' => ['nullable', 'string', 'max:191'],
            'affiliation.position_title' => ['nullable', 'string', 'max:191'],
            'affiliation.metadata' => ['nullable', 'array'],
        ]);

        $result = $this->syncService->syncFromSource('siakad', UserAffiliation::TYPE_MAHASISWA, $validated);

        return response()->json([
            'status' => $result['created'] ? 'created' : 'updated',
            'sso_uuid' => $result['user']->uuid,
            'nim' => $result['user']->primaryNim(),
            'affiliations' => $result['user']->activeAffiliationTypes(),
        ]);
    }
}
