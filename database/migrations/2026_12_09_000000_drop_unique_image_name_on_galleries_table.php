<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('galleries')) {
            return;
        }

        $hasIndex = collect(DB::select("SHOW INDEX FROM `galleries` WHERE Key_name = 'galleries_image_name_unique'"))->isNotEmpty();
        if ($hasIndex) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->dropUnique('galleries_image_name_unique');
            });
        }
    }

    public function down(): void
    {
        // Leave non-unique to allow multiple photos under the same gallery title.
    }
};
