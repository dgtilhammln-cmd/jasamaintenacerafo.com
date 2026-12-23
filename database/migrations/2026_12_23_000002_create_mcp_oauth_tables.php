<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mcp_oauth_clients')) {
            Schema::create('mcp_oauth_clients', function (Blueprint $table) {
                $table->id();
                $table->string('client_id', 255)->unique();
                $table->string('client_secret_hash', 64)->nullable();
                $table->string('client_name', 200)->default('MCP AI Client');
                $table->json('redirect_uris');
                $table->json('grant_types')->nullable();
                $table->string('token_endpoint_auth_method', 50)->default('none');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('mcp_oauth_codes')) {
            Schema::create('mcp_oauth_codes', function (Blueprint $table) {
                $table->id();
                $table->string('code_hash', 64)->unique();
                $table->string('client_id', 255)->index();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('redirect_uri', 1000);
                $table->string('code_challenge', 255)->nullable();
                $table->string('code_challenge_method', 20)->nullable();
                $table->string('scope', 255)->default('mcp:read mcp:write');
                $table->string('resource', 500)->nullable();
                $table->timestamp('expires_at');
                $table->timestamp('used_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('mcp_oauth_tokens')) {
            Schema::create('mcp_oauth_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('access_token_hash', 64)->unique();
                $table->string('refresh_token_hash', 64)->nullable()->unique();
                $table->string('client_id', 255)->index();
                $table->string('client_name', 200)->nullable();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('scope', 255)->default('mcp:read mcp:write');
                $table->timestamp('expires_at');
                $table->timestamp('refresh_expires_at')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mcp_oauth_tokens');
        Schema::dropIfExists('mcp_oauth_codes');
        Schema::dropIfExists('mcp_oauth_clients');
    }
};
