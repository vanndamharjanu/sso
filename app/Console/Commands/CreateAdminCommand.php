<?php

namespace App\Console\Commands;

use App\Models\UserAffiliation;
use App\Services\IdentitySyncService;
use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    protected $signature = 'sso:create-admin
                            {nip : NIP Administrator SSO}
                            {--name=Administrator SSO : Nama lengkap}
                            {--email= : Email opsional untuk Google Login}
                            {--password= : Kata sandi awal (minimal 8 karakter)}';

    protected $description = 'Buat atau promosikan akun Administrator SSO UIN SAIZU berdasarkan NIP';

    public function handle(IdentitySyncService $syncService): int
    {
        $nip = preg_replace('/\s+/', '', (string) $this->argument('nip'));
        $password = (string) ($this->option('password') ?: $this->secret('Masukkan kata sandi awal (minimal 8 karakter)'));

        if (strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $result = $syncService->syncFromSource('manual', UserAffiliation::TYPE_PEGAWAI, [
            'source_record_id' => 'admin:' . $nip,
            'name' => (string) $this->option('name'),
            'nip' => $nip,
            'email' => $this->option('email') ?: null,
            'password_plain' => $password,
            'is_active' => true,
            'is_admin' => true,
            'affiliation' => [
                'sub_type' => 'OPERATOR',
                'status' => 'active',
                'unit_name' => 'PTIPD / Administrator SSO',
                'position_title' => 'Administrator SSO',
            ],
        ]);

        $user = $result['user'];
        $this->info("Administrator SSO siap: {$user->name} (NIP: {$nip}, UUID: {$user->uuid})");

        return self::SUCCESS;
    }
}
