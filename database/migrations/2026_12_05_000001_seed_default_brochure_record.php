<?php

use App\Models\Brochure;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('brochures') || Brochure::count() > 0) {
            return;
        }

        $sourcePdf = public_path('img/vertis_profile.pdf');
        if (!file_exists($sourcePdf)) {
            return;
        }

        $dir = public_path('brochures');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $targetName = 'vertis_profile.pdf';
        if (copy($sourcePdf, $dir . DIRECTORY_SEPARATOR . $targetName)) {
            Brochure::create([
                'title' => 'Company Profile Brochure',
                'file' => $targetName,
                'is_active' => true,
            ]);
        }
    }

    public function down(): void
    {
        // Intentionally preserve admin-managed brochures on rollback.
    }
};
