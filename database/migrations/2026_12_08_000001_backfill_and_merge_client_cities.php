<?php

use App\Models\ClientDetails;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('client_detail_sub_categories')) {
            return;
        }

        // 1. Backfill existing single sub_category relationship into pivot table
        $now = now();
        $clients = ClientDetails::orderBy('id')->get();
        foreach ($clients as $client) {
            if (!empty($client->sub_category)) {
                DB::table('client_detail_sub_categories')->updateOrInsert(
                    [
                        'client_detail_id' => $client->id,
                        'client_sub_category_id' => $client->sub_category,
                    ],
                    [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        // 2. Merge duplicate client entries within the same industry across multiple cities
        $grouped = [];
        foreach ($clients as $client) {
            $normName = strtolower(trim(preg_replace('/\s+/', ' ', (string) $client->logo_name)));
            $key = $client->category . '|' . $normName;
            $grouped[$key][] = $client;
        }

        foreach ($grouped as $entries) {
            if (count($entries) <= 1) {
                continue;
            }

            $primary = array_shift($entries);
            foreach ($entries as $dup) {
                $dupCityIds = DB::table('client_detail_sub_categories')
                    ->where('client_detail_id', $dup->id)
                    ->pluck('client_sub_category_id')
                    ->all();

                if (!empty($dup->sub_category) && !in_array($dup->sub_category, $dupCityIds, true)) {
                    $dupCityIds[] = $dup->sub_category;
                }

                foreach ($dupCityIds as $cityId) {
                    DB::table('client_detail_sub_categories')->updateOrInsert(
                        [
                            'client_detail_id' => $primary->id,
                            'client_sub_category_id' => $cityId,
                        ],
                        [
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }

                // Remove duplicate row (unlink image file only if unused by any other row)
                if (!empty($dup->image) && ClientDetails::where('id', '!=', $dup->id)->where('image', $dup->image)->count() === 0) {
                    $path = public_path('clients/' . $dup->image);
                    if (file_exists($path)) {
                        @unlink($path);
                    }
                }
                $dup->delete();
            }
        }
    }

    public function down(): void
    {
        // Non-destructive on rollback.
    }
};
