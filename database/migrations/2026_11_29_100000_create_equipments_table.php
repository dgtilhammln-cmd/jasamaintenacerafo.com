<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('equipments')) {
            Schema::create('equipments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('brand')->nullable();
                $table->string('model_type')->nullable();
                $table->string('category')->default('Testing Equipment');
                $table->string('specs')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('calibration_status')->default('Terkalibrasi Berkala');
                $table->string('ownership')->default('Milik Sendiri (In-House)');
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->timestamps();

                $table->index(['category', 'is_active', 'order']);
                $table->index('brand');
            });
        }

        // Auto-seed initial 41 equipment items
        $jsonPath = base_path('equipment_master_list.json');
        if (file_exists($jsonPath) && DB::table('equipments')->count() === 0) {
            $raw = json_decode(file_get_contents($jsonPath), true);
            if (is_array($raw)) {
                $now = now();
                $insertData = [];
                foreach ($raw as $idx => $item) {
                    $brand = $item['brand'] ?? '';
                    $name = $item['name'] ?? '';
                    $modelType = $item['model_type'] ?? '';
                    $slug = Str::slug($brand . '-' . $name . '-' . $modelType);

                    $insertData[] = [
                        'name'               => $name,
                        'slug'               => $slug,
                        'brand'              => $brand,
                        'model_type'         => $modelType,
                        'category'           => $item['category'] ?? 'Testing Equipment',
                        'specs'              => $item['specs'] ?? null,
                        'description'        => $item['description'] ?? null,
                        'image'              => $item['image'] ?? null,
                        'calibration_status' => 'Terkalibrasi Berkala',
                        'ownership'          => 'Milik Sendiri (In-House)',
                        'order'              => $idx + 1,
                        'is_active'          => true,
                        'is_featured'        => ($idx < 6),
                        'created_at'         => $now,
                        'updated_at'         => $now,
                    ];
                }

                if (!empty($insertData)) {
                    DB::table('equipments')->insert($insertData);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
