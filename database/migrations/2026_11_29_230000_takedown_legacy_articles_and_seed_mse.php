<?php

use Illuminate\Database\Migrations\Migration;
use Database\Seeders\MSEArticleSeeder;

return new class extends Migration
{
    public function up(): void
    {
        // Execute the MSE Article seeder directly to purge old articles and populate new MSE articles
        (new MSEArticleSeeder())->run();
    }

    public function down(): void
    {
        // No rollback needed for article seed
    }
};
