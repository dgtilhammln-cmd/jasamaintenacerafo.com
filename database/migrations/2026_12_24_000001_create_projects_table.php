<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category', 120)->default('Maintenance')->index();
                $table->unsignedSmallInteger('year')->nullable()->index();
                $table->string('client', 255)->nullable();
                $table->string('location', 255)->nullable();
                $table->string('period', 160)->nullable();
                $table->string('status', 80)->default('Selesai');
                $table->text('summary')->nullable();
                $table->longText('description')->nullable();
                $table->json('highlights')->nullable();
                $table->string('image')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_desc')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_active')->default(true)->index();
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        if (\App\Models\Project::count() === 0 && file_exists(database_path('seeders/data/mse_projects.json'))) {
            (new \Database\Seeders\ProjectSeeder())->run();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
