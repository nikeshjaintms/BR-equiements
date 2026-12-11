<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_detail_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_detail_id')->constrained('client_details')->onDelete('cascade');
            $table->foreignId('client_sub_category_id')->constrained('client_sub_categories')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['client_detail_id', 'client_sub_category_id'], 'cd_sub_cat_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_detail_sub_categories');
    }
};
