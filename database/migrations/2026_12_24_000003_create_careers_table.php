<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('careers')) {
            Schema::create('careers', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('division', 120)->nullable();
                $table->string('location', 200)->default('Surabaya, Jawa Timur');
                $table->string('employment_type', 60)->default('FULL_TIME');
                $table->text('summary')->nullable();
                $table->json('responsibilities')->nullable();
                $table->json('requirements')->nullable();
                $table->date('closing_date')->nullable();
                $table->string('closing_label', 120)->nullable();
                $table->string('apply_email', 160)->default('office@mse.co.id');
                $table->string('meta_title')->nullable();
                $table->text('meta_desc')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        if (\App\Models\Career::count() === 0) {
            (new \Database\Seeders\CareerSeeder())->run();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
