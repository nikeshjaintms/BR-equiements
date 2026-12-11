<?php

use App\Models\SectionGallery;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('section_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 60)->index();
            $table->string('title', 255)->nullable();
            $table->string('image', 500);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_cover')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $rows = array_map(function ($item) use ($now) {
            return [
                'section_key' => $item['section_key'],
                'title' => $item['title'],
                'image' => $item['image'],
                'sort_order' => $item['sort_order'],
                'is_cover' => $item['is_cover'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, SectionGallery::defaultSeedItems());

        DB::table('section_galleries')->insert($rows);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_galleries');
    }
};
