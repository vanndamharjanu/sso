<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_identifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 30);
            $table->string('value', 191);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_login_allowed')->default(true);
            $table->string('status', 20)->default('active');
            $table->string('source_system', 30)->default('manual');
            $table->string('source_record_id', 100)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['type', 'value']);
            $table->index(['user_id', 'type', 'is_primary']);
            $table->index(['source_system', 'source_record_id']);
        });

        Schema::create('user_affiliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('affiliation_type', 30);
            $table->string('sub_type', 40)->nullable();
            $table->string('status', 20)->default('active');
            $table->string('identifier_value', 100)->nullable();
            $table->string('unit_code', 50)->nullable();
            $table->string('unit_name', 191)->nullable();
            $table->string('position_title', 191)->nullable();
            $table->string('source_system', 30)->default('manual');
            $table->string('source_record_id', 100)->nullable();
            $table->json('metadata')->nullable();
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['source_system', 'source_record_id', 'affiliation_type'], 'uq_affiliation_source_record');
            $table->index(['user_id', 'affiliation_type', 'status']);
        });

        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->string('slug', 80)->nullable()->unique()->after('name');
            $table->string('description', 255)->nullable()->after('slug');
            $table->string('home_url', 255)->nullable()->after('description');
            $table->string('logo_url', 255)->nullable()->after('home_url');
            $table->boolean('is_first_party')->default(false)->after('revoked');
            $table->json('allowed_affiliations')->nullable()->after('is_first_party');
            $table->json('post_logout_redirect_uris')->nullable()->after('allowed_affiliations');
            $table->string('owner_contact', 150)->nullable()->after('post_logout_redirect_uris');
        });

        Schema::create('auth_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->uuid('oauth_client_id')->nullable()->index();
            $table->string('event', 50)->index();
            $table->string('identifier_used', 191)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('source_system', 30)->index();
            $table->string('status', 20)->default('completed');
            $table->unsignedInteger('records_processed')->default(0);
            $table->unsignedInteger('records_created')->default(0);
            $table->unsignedInteger('records_updated')->default(0);
            $table->unsignedInteger('records_failed')->default(0);
            $table->text('error_summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('auth_audit_logs');

        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'description',
                'home_url',
                'logo_url',
                'is_first_party',
                'allowed_affiliations',
                'post_logout_redirect_uris',
                'owner_contact',
            ]);
        });

        Schema::dropIfExists('user_affiliations');
        Schema::dropIfExists('user_identifiers');
    }
};
