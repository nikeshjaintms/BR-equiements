<?php

use App\Models\ProductImage;
use App\Models\Products;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_images') || ProductImage::count() > 0) {
            return;
        }

        $defaults = [
            ['image' => 'img/services/direct_system_on_struture.jpg', 'alt_text' => 'On Structure', 'sort_order' => 1],
            ['image' => 'img/services/direct_system_installed_outside_building.jpg', 'alt_text' => 'Outside Building', 'sort_order' => 2],
            ['image' => 'img/services/flame_proof.jpg', 'alt_text' => 'Flame Proof', 'sort_order' => 3],
            ['image' => 'img/services/indirect_single_mast.jpg', 'alt_text' => 'Indirect Mast', 'sort_order' => 4],
        ];

        foreach (Products::all() as $product) {
            foreach ($defaults as $item) {
                if (file_exists(public_path($item['image']))) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $item['image'],
                        'alt_text' => $item['alt_text'],
                        'sort_order' => $item['sort_order'],
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Preserve admin-managed product images on rollback.
    }
};
