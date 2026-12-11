<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SectionGallery extends Model
{
    use HasFactory;

    protected $table = 'section_galleries';

    protected $fillable = [
        'section_key',
        'title',
        'image',
        'sort_order',
        'is_cover',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_cover' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const SECTIONS = [
        'manufacturing' => [
            'label' => '01. In-House Manufacturing',
            'group' => 'Process Steps',
            'has_card_cover' => false,
            'default_cover' => 'img/In-house/Industrial Steel Fabrication Workshop.png',
        ],
        'projects' => [
            'label' => '02. Installed Across India',
            'group' => 'Process Steps',
            'has_card_cover' => false,
            'default_cover' => 'img/Across India/WhatsApp Image 2026-12-04 at 2.53.20 PM.jpeg',
        ],
        'capacity' => [
            'label' => '03. 500 kgs to 25 Ton',
            'group' => 'Process Steps',
            'has_card_cover' => false,
            'default_cover' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.09 PM.jpeg',
        ],
        'height' => [
            'label' => '04. Up to 100 ft Travel',
            'group' => 'Process Steps',
            'has_card_cover' => false,
            'default_cover' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.45.14 PM.jpeg',
        ],
        'direct_system' => [
            'label' => 'Direct System – With Bore-Well',
            'group' => 'Lift Systems Cards',
            'has_card_cover' => true,
            'default_cover' => 'img/services/direct_system_installed_outside_building.jpg',
        ],
        'indirect_system' => [
            'label' => 'Indirect System – Bore-Less',
            'group' => 'Lift Systems Cards',
            'has_card_cover' => true,
            'default_cover' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.10.16 PM.jpeg',
        ],
        'flameproof_system' => [
            'label' => 'Flameproof System',
            'group' => 'Lift Systems Cards',
            'has_card_cover' => true,
            'default_cover' => 'img/Flame proff/WhatsApp Image 2026-12-04 at 3.00.24 PM.jpeg',
        ],
    ];

    /**
     * Build a properly encoded asset URL for a public-relative image path.
     */
    public static function imageUrl(string $relativePath): string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        $encoded = implode('/', array_map('rawurlencode', explode('/', $clean)));
        return asset($encoded);
    }

    /**
     * Return default static gallery definitions used when the table has no records.
     */
    public static function defaultSeedItems(): array
    {
        return [
            // 01. In-House Manufacturing
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Industrial Steel Fabrication Workshop', 'image' => 'img/In-house/Industrial Steel Fabrication Workshop.png', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Heavy Structural Fabrication', 'image' => 'img/In-house/arjun colour.jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Factory Assembly & Components', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.25 PM.jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Cylinder & Piston Machining', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.25 PM (1).jpeg', 'sort_order' => 4, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Power Pack & Structural Frame', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.25 PM (2).jpeg', 'sort_order' => 5, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: In-House Fabrication Bay', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.26 PM.jpeg', 'sort_order' => 6, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Precision Welding & Testing', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.27 PM.jpeg', 'sort_order' => 7, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Control Panel & Hydraulic Assembly', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.27 PM (1).jpeg', 'sort_order' => 8, 'is_cover' => false],
            ['section_key' => 'manufacturing', 'title' => 'In-House Manufacturing: Factory Floor Dispatch Ready', 'image' => 'img/In-house/WhatsApp Image 2026-12-04 at 2.29.28 PM.jpeg', 'sort_order' => 9, 'is_cover' => false],

            // 02. Installed Across India
            ['section_key' => 'projects', 'title' => 'Installed Across India: Commissioned Industrial Goods Lift', 'image' => 'img/Across India/WhatsApp Image 2026-12-04 at 2.53.20 PM.jpeg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'projects', 'title' => 'Installed Across India: Multi-Floor Factory Installation', 'image' => 'img/Across India/WhatsApp Image 2026-12-04 at 2.53.21 PM.jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'projects', 'title' => 'Installed Across India: Industrial Plant Material Hoist', 'image' => 'img/Across India/WhatsApp Image 2026-12-04 at 2.53.22 PM.jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'projects', 'title' => 'Installed Across India: Warehouse Vertical Lift Deployment', 'image' => 'img/Across India/WhatsApp Image 2026-12-04 at 2.53.22 PM (1).jpeg', 'sort_order' => 4, 'is_cover' => false],

            // 03. 500 kgs to 25 Ton
            ['section_key' => 'capacity', 'title' => '500 kgs to 25 Ton: Heavy Payload Hydraulic Lift Platform', 'image' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.09 PM.jpeg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'capacity', 'title' => '500 kgs to 25 Ton: Reinforced Heavy-Duty Carriage', 'image' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.09 PM (1).jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'capacity', 'title' => '500 kgs to 25 Ton: High-Capacity Industrial Goods Lift', 'image' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.09 PM (2).jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'capacity', 'title' => '500 kgs to 25 Ton: Heavy Die, Mould & Pallet Platform', 'image' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.10 PM.jpeg', 'sort_order' => 4, 'is_cover' => false],
            ['section_key' => 'capacity', 'title' => '500 kgs to 25 Ton: Multi-Ton Hydraulic Cylinder System', 'image' => 'img/500 kg to 25 Ton/WhatsApp Image 2026-12-04 at 2.39.59 PM.jpeg', 'sort_order' => 5, 'is_cover' => false],

            // 04. Up to 100 ft Travel
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: Multi-Storey Industrial Lift Tower', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.45.14 PM.jpeg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: High-Rise Exterior Lift Structure', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.45.14 PM (1).jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: Multi-Level Plant Material Hoist', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.48.39 PM.jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: Tall Structural Steel Lift Shaft', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.48.40 PM.jpeg', 'sort_order' => 4, 'is_cover' => false],
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: Vertical Mast & Multi-Floor Access', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.48.40 PM (1).jpeg', 'sort_order' => 5, 'is_cover' => false],
            ['section_key' => 'height', 'title' => 'Up to 100 ft Travel: High Elevation Goods Lift Installation', 'image' => 'img/Up to 100 ft/WhatsApp Image 2026-12-04 at 2.49.23 PM.jpeg', 'sort_order' => 6, 'is_cover' => false],

            // Direct System – With Bore-Well
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: Installed Outside Building', 'image' => 'img/services/direct_system_installed_outside_building.jpg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: On Self-Supporting Steel Structure', 'image' => 'img/services/direct_system_on_struture.jpg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: Heavy-Duty Direct Piston Lift', 'image' => 'img/services/direct_system.JPG', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: Direct Cylinder Under Platform', 'image' => 'img/direct-sys.png', 'sort_order' => 4, 'is_cover' => false],
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: Industrial Goods Lift Installation', 'image' => 'img/hero-genx-direct.jpg', 'sort_order' => 5, 'is_cover' => false],
            ['section_key' => 'direct_system', 'title' => 'Direct System – With Bore-Well: Cylinder & Reinforced Platform', 'image' => 'img/services/cylinder_and_platform.JPG', 'sort_order' => 6, 'is_cover' => false],

            // Indirect System – Bore-Less
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Self-Supporting Mast & Power Pack', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.10.16 PM.jpeg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Bore-Less Industrial Lift Setup', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.10.35 PM.jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Compact Structure Installation', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.10.36 PM.jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Multi-Floor Bore-Less Goods Lift', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.12.19 PM.jpeg', 'sort_order' => 4, 'is_cover' => false],
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Side-Mounted Hydraulic Mast', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.12.19 PM (1).jpeg', 'sort_order' => 5, 'is_cover' => false],
            ['section_key' => 'indirect_system', 'title' => 'Indirect System – Bore-Less: Heavy-Duty Indirect Platform Lift', 'image' => 'img/Indirect/WhatsApp Image 2026-12-04 at 3.12.20 PM.jpeg', 'sort_order' => 6, 'is_cover' => false],

            // Flameproof System
            ['section_key' => 'flameproof_system', 'title' => 'Flameproof System: Hazardous Area Hydraulic Goods Lift', 'image' => 'img/Flame proff/WhatsApp Image 2026-12-04 at 3.00.24 PM.jpeg', 'sort_order' => 1, 'is_cover' => true],
            ['section_key' => 'flameproof_system', 'title' => 'Flameproof System: Certified Flameproof Panel & Motor Setup', 'image' => 'img/Flame proff/WhatsApp Image 2026-12-04 at 3.00.24 PM (1).jpeg', 'sort_order' => 2, 'is_cover' => false],
            ['section_key' => 'flameproof_system', 'title' => 'Flameproof System: Gas Group IIA, IIB & IIC Compliant Lift', 'image' => 'img/Flame proff/WhatsApp Image 2026-12-04 at 3.04.43 PM.jpeg', 'sort_order' => 3, 'is_cover' => false],
            ['section_key' => 'flameproof_system', 'title' => 'Flameproof System: API, Chemical & Solvent Zone Installation', 'image' => 'img/Flame proff/WhatsApp Image 2026-12-04 at 3.07.32 PM.jpeg', 'sort_order' => 4, 'is_cover' => false],
        ];
    }

    /**
     * Load processGalleries (for lightbox popups) and systemCovers (for card thumbnails).
     */
    public static function getFrontendData(): array
    {
        $galleries = [];
        $covers = [];

        foreach (self::SECTIONS as $key => $meta) {
            $galleries[$key] = [];
            $covers[$key] = self::imageUrl($meta['default_cover']);
        }

        try {
            if (Schema::hasTable('section_galleries')) {
                $items = self::where('is_active', true)
                    ->orderBy('section_key')
                    ->orderByDesc('is_cover')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                foreach ($items as $item) {
                    if (!isset($galleries[$item->section_key])) {
                        continue;
                    }
                    $url = self::imageUrl($item->image);
                    $galleries[$item->section_key][] = [
                        'src' => $url,
                        'title' => $item->title ?: (self::SECTIONS[$item->section_key]['label'] ?? ''),
                    ];
                }

                foreach (array_keys(self::SECTIONS) as $key) {
                    if (!empty($galleries[$key])) {
                        $covers[$key] = $galleries[$key][0]['src'];
                    }
                }

                return ['processGalleries' => $galleries, 'systemCovers' => $covers];
            }
        } catch (\Throwable $e) {
            // Fall through to static defaults if database isn't ready yet.
        }

        foreach (self::defaultSeedItems() as $row) {
            $galleries[$row['section_key']][] = [
                'src' => self::imageUrl($row['image']),
                'title' => $row['title'],
            ];
        }

        return ['processGalleries' => $galleries, 'systemCovers' => $covers];
    }
}
