<?php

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
        if (!Schema::hasTable('galleries')) {
            return;
        }

        Schema::table('galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('galleries', 'album_order')) {
                $table->unsignedInteger('album_order')->default(0)->after('image_name');
            }
            if (!Schema::hasColumn('galleries', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('album_order');
            }
        });

        // Backfill deterministic 1-based ordering matching the current display order.
        $rows = DB::table('galleries')->orderBy('id', 'asc')->get();
        if ($rows->isEmpty()) {
            return;
        }

        $groups = [];
        foreach ($rows as $row) {
            $title = trim((string) ($row->image_name ?? ''));
            if ($title === '') {
                $title = 'Hydraulic Goods Lift';
            }
            $key = mb_strtolower($title);
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'latest_id' => $row->id,
                    'ids' => [],
                ];
            }
            if ($row->id > $groups[$key]['latest_id']) {
                $groups[$key]['latest_id'] = $row->id;
            }
            $groups[$key]['ids'][] = $row->id;
        }

        uasort($groups, fn($a, $b) => $b['latest_id'] <=> $a['latest_id']);

        $albumPos = 1;
        foreach ($groups as $group) {
            $photoPos = 1;
            foreach ($group['ids'] as $id) {
                DB::table('galleries')
                    ->where('id', $id)
                    ->update([
                        'album_order' => $albumPos,
                        'sort_order' => $photoPos,
                    ]);
                $photoPos++;
            }
            $albumPos++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('galleries')) {
            return;
        }

        Schema::table('galleries', function (Blueprint $table) {
            if (Schema::hasColumn('galleries', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
            if (Schema::hasColumn('galleries', 'album_order')) {
                $table->dropColumn('album_order');
            }
        });
    }
};
