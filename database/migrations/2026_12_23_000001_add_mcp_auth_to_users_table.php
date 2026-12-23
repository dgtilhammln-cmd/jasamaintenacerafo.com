<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'mcp_token_hash')) {
                $table->string('mcp_token_hash', 64)->nullable()->unique()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'mcp_token_created_at')) {
                $table->timestamp('mcp_token_created_at')->nullable()->after('mcp_token_hash');
            }
            if (!Schema::hasColumn('users', 'mcp_token_last_used_at')) {
                $table->timestamp('mcp_token_last_used_at')->nullable()->after('mcp_token_created_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['mcp_token_last_used_at', 'mcp_token_created_at', 'mcp_token_hash'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    if ($col === 'mcp_token_hash') {
                        $table->dropUnique(['mcp_token_hash']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
