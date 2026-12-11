<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('popups', function (Blueprint $table) {
            if (!Schema::hasColumn('popups', 'pc_width')) {
                $table->unsignedSmallInteger('pc_width')->nullable()->default(600)->after('link');
            }
            if (!Schema::hasColumn('popups', 'pc_height')) {
                $table->unsignedSmallInteger('pc_height')->nullable()->after('pc_width');
            }
            if (!Schema::hasColumn('popups', 'mobile_width')) {
                $table->unsignedSmallInteger('mobile_width')->nullable()->default(340)->after('pc_height');
            }
            if (!Schema::hasColumn('popups', 'mobile_height')) {
                $table->unsignedSmallInteger('mobile_height')->nullable()->after('mobile_width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('popups', function (Blueprint $table) {
            foreach (['pc_width', 'pc_height', 'mobile_width', 'mobile_height'] as $col) {
                if (Schema::hasColumn('popups', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
