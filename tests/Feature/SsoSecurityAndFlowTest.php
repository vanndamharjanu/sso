<?php

namespace Tests\Feature;

use App\Models\AuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use App\Models\UserAffiliation;
use App\Models\UserIdentifier;
use App\Services\IdentitySyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Passport;
use Tests\TestCase;

class SsoSecurityAndFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.sso_internal.sync_token', 'secret-sync-token-123');
    }

    public function test_login_accepts_nip_only_and_rejects_email_login(): void
    {
        $sync = app(IdentitySyncService::class);
        $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:10',
            'name' => 'Dr. Ahmad Fauzi',
            'nip' => '198501012015031001',
            'email' => 'ahmad@uinsaizu.ac.id',
            'password_plain' => 'SandiAman2026!',
            'is_active' => true,
            'affiliation' => ['sub_type' => 'PNS', 'status' => 'active'],
        ]);

        // Email tidak boleh dipakai login
        $emailAttempt = $this->post('/login', [
            'nip' => 'ahmad@uinsaizu.ac.id',
            'password' => 'SandiAman2026!',
        ]);
        $emailAttempt->assertSessionHasErrors('nip');
        $this->assertGuest();

        // Login menggunakan NIP berhasil
        $nipAttempt = $this->post('/login', [
            'nip' => '198501012015031001',
            'password' => 'SandiAman2026!',
        ]);
        $nipAttempt->assertRedirect(route('portal.index'));
        $this->assertAuthenticated();
    }

    public function test_sync_pegawai_status_change_preserves_uuid_and_marks_old_nip_historical(): void
    {
        $first = $this->withHeaders(['X-SSO-Sync-Token' => 'secret-sync-token-123'])
            ->postJson('/api/internal/sync/pegawai', [
                'source_record_id' => 'pegawai:77',
                'name' => 'Siti Rahmawati',
                'nip' => 'BLU20230077',
                'nik' => '3302112233445566',
                'password_hash' => Hash::make('Rahasia77!'),
                'is_active' => true,
                'affiliation' => [
                    'sub_type' => 'Kontrak BLU',
                    'status' => 'active',
                    'unit_name' => 'FTIK',
                ],
            ]);

        $first->assertOk()->assertJsonPath('status', 'created');
        $originalUuid = $first->json('sso_uuid');

        // Diangkat PPPK -> NIP baru terbit untuk source_record_id yang sama
        $second = $this->withHeaders(['X-SSO-Sync-Token' => 'secret-sync-token-123'])
            ->postJson('/api/internal/sync/pegawai', [
                'source_record_id' => 'pegawai:77',
                'name' => 'Siti Rahmawati, M.Pd.',
                'nip' => '199305052026042007',
                'nik' => '3302112233445566',
                'is_active' => true,
                'affiliation' => [
                    'sub_type' => 'PPPK',
                    'status' => 'active',
                    'unit_name' => 'FTIK',
                ],
            ]);

        $second->assertOk()
            ->assertJsonPath('status', 'updated')
            ->assertJsonPath('sso_uuid', $originalUuid)
            ->assertJsonPath('nip', '199305052026042007');

        $this->assertDatabaseHas('user_identifiers', [
            'type' => UserIdentifier::TYPE_NIP,
            'value' => 'BLU20230077',
            'status' => UserIdentifier::STATUS_HISTORICAL,
            'is_primary' => false,
        ]);

        $this->assertDatabaseHas('user_identifiers', [
            'type' => UserIdentifier::TYPE_NIP,
            'value' => '199305052026042007',
            'status' => UserIdentifier::STATUS_ACTIVE,
            'is_primary' => true,
        ]);
    }

    public function test_dual_role_pegawai_and_mahasiswa_share_single_uuid_via_nik_hash(): void
    {
        $headers = ['X-SSO-Sync-Token' => 'secret-sync-token-123'];

        $peg = $this->withHeaders($headers)->postJson('/api/internal/sync/pegawai', [
            'source_record_id' => 'pegawai:88',
            'name' => 'Rudi Hartono',
            'nip' => '199108082020121008',
            'nik' => '3302998877665544',
            'is_active' => true,
            'affiliation' => ['sub_type' => 'PNS', 'status' => 'active'],
        ]);
        $peg->assertOk();

        $mhs = $this->withHeaders($headers)->postJson('/api/internal/sync/mahasiswa', [
            'source_record_id' => 'mhs:25410088',
            'name' => 'Rudi Hartono',
            'nim' => '25410088',
            'nik' => '3302998877665544',
            'is_active' => true,
            'affiliation' => ['sub_type' => 'S2', 'status' => 'active', 'unit_name' => 'Pascasarjana'],
        ]);

        $mhs->assertOk()
            ->assertJsonPath('status', 'updated')
            ->assertJsonPath('sso_uuid', $peg->json('sso_uuid'));

        $this->assertSame(1, User::count());
        $user = User::firstOrFail();
        $this->assertEqualsCanonicalizing(['pegawai', 'mahasiswa'], $user->activeAffiliationTypes());
    }

    public function test_sync_endpoint_rejects_invalid_token(): void
    {
        $this->withHeaders(['X-SSO-Sync-Token' => 'wrong-token'])
            ->postJson('/api/internal/sync/pegawai', [
                'source_record_id' => 'pegawai:1',
                'name' => 'Test',
                'nip' => '123456',
            ])
            ->assertStatus(401);
    }

    public function test_userinfo_and_authorize_enforce_client_allowed_affiliations(): void
    {
        $sync = app(IdentitySyncService::class);
        $mhs = $sync->syncFromSource('siakad', UserAffiliation::TYPE_MAHASISWA, [
            'source_record_id' => 'mhs:20260001',
            'name' => 'Mahasiswa Uji',
            'nim' => '20260001',
            'password_plain' => 'SandiMhs2026!',
            'is_active' => true,
            'affiliation' => ['sub_type' => 'S1', 'status' => 'active'],
        ])['user'];

        $simokhClient = OAuthClient::create([
            'name' => 'SIM-OKH',
            'slug' => 'simokh',
            'redirect_uris' => ['http://simokh.local/auth/sso/callback'],
            'grant_types' => ['authorization_code', 'refresh_token'],
            'revoked' => false,
            'is_first_party' => true,
            'allowed_affiliations' => ['pegawai'],
        ]);

        // Mahasiswa login lewat sesi nyata lalu mencoba otorisasi ke aplikasi khusus pegawai -> ditolak 403
        $this->post('/login', [
            'nip' => '20260001',
            'password' => 'SandiMhs2026!',
        ])->assertRedirect(route('portal.index'));

        $this->get('/oauth/authorize?client_id=' . $simokhClient->id . '&redirect_uri=http://simokh.local/auth/sso/callback&response_type=code&scope=userinfo')
            ->assertStatus(403)
            ->assertSee('Akses Dibatasi');

        $this->assertDatabaseHas('auth_audit_logs', [
            'user_id' => $mhs->id,
            'oauth_client_id' => $simokhClient->id,
            'event' => 'affiliation_denied',
        ]);

        // Pegawai aktif dapat mengambil claims dari /api/userinfo
        $peg = $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:99',
            'name' => 'Pegawai Aktif',
            'nip' => '198809092019031009',
            'password_plain' => 'SandiPeg2026!',
            'is_active' => true,
            'affiliation' => ['sub_type' => 'PNS', 'status' => 'active', 'unit_name' => 'Biro AUPK'],
        ])['user'];

        Passport::actingAs($peg, ['userinfo'], 'api');
        $this->getJson('/api/userinfo')
            ->assertOk()
            ->assertJsonPath('sub', $peg->uuid)
            ->assertJsonPath('nip', '198809092019031009')
            ->assertJsonPath('pegawai.unit_name', 'Biro AUPK');
    }

    public function test_sso_logout_prevents_open_redirect_to_unregistered_domain(): void
    {
        $sync = app(IdentitySyncService::class);
        $user = $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:55',
            'name' => 'User Logout',
            'nip' => '198707072018031007',
            'password_plain' => 'Sandi5566!',
            'is_active' => true,
        ])['user'];

        $client = OAuthClient::create([
            'name' => 'SIM-OKH',
            'slug' => 'simokh-logout',
            'redirect_uris' => ['http://simokh.local/auth/sso/callback'],
            'post_logout_redirect_uris' => ['http://simokh.local/login'],
            'grant_types' => ['authorization_code'],
            'revoked' => false,
            'is_first_party' => true,
            'allowed_affiliations' => ['pegawai'],
        ]);

        // Domain asing ditolak: tidak logout (anti Logout CSRF) dan tidak redirect ke domain luar
        $this->actingAs($user)
            ->get('/sso/logout?client_id=' . $client->id . '&post_logout_redirect_uri=https://evil.example/phish')
            ->assertRedirect(route('portal.index'));

        $this->assertAuthenticatedAs($user);

        // Domain terdaftar diizinkan -> sesi diakhiri dan diarahkan balik ke klien
        $this->actingAs($user)
            ->get('/sso/logout?client_id=' . $client->id . '&post_logout_redirect_uri=http://simokh.local/login')
            ->assertRedirect('http://simokh.local/login');

        $this->assertGuest();
    }

    public function test_suspended_user_is_immediately_logged_out_by_active_middleware(): void
    {
        $user = app(IdentitySyncService::class)->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:333',
            'name' => 'Pegawai Ditangguhkan',
            'nip' => '199303032020121033',
            'password_plain' => 'SandiAman333!',
            'is_active' => true,
        ])['user'];

        $this->actingAs($user);
        $user->forceFill(['status' => User::STATUS_SUSPENDED])->save();

        $this->get('/portal')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('nip');

        $this->assertGuest();
    }

    public function test_admin_pages_enforce_admin_role_and_render_cleanly(): void
    {
        $sync = app(IdentitySyncService::class);
        $pegawai = $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:201',
            'name' => 'Staf Biasa',
            'nip' => '199401012022031001',
            'password_plain' => 'SandiStaf123!',
            'is_active' => true,
            'is_admin' => false,
        ])['user'];

        $admin = $sync->syncFromSource('simokh', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'pegawai:202',
            'name' => 'Admin SSO',
            'nip' => '198001012010011001',
            'password_plain' => 'SandiAdmin123!',
            'is_active' => true,
            'is_admin' => true,
        ])['user'];

        $this->actingAs($pegawai)->get('/portal')->assertOk()->assertSee('Portal Aplikasi UIN SAIZU');
        $this->actingAs($pegawai)->get('/akun')->assertOk()->assertSee('Identitas Akun');
        $this->actingAs($pegawai)->get('/admin/clients')->assertStatus(403);
        $this->actingAs($pegawai)->get('/admin/users')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/clients')->assertOk()->assertSee('Aplikasi Klien SSO');
        $this->actingAs($admin)->get('/admin/clients/create')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Pengguna SSO');
        $this->actingAs($admin)->get('/admin/users/' . $pegawai->uuid)->assertOk()->assertSee($pegawai->uuid);
        $this->actingAs($admin)->get('/admin/audit-logs')->assertOk()->assertSee('Log Akses dan Keamanan');
    }
}
