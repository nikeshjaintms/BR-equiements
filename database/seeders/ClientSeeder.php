<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClientCategory;
use App\Models\ClientSubCategory;
use App\Models\ClientDetails;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clientImages = [];
        $files = File::files(public_path('clients'));
        foreach ($files as $file) {
            $clientImages[] = $file->getFilename();
        }

        $sectors = [
            [
                'name' => 'Pharma Sector',
                'slug' => 'pharma-sector',
                'subcategories' => [
                    [
                        'name' => 'Ahmedabad',
                        'slug' => 'pharma-ahmedabad',
                        'clients' => ['Sun Pharma', 'Zydus Hospira', 'Cadila Pharmaceuticals', 'Intas Pharmaceuticals', 'Torrent Pharma', 'Eris Lifesciences', 'Lincoln Pharmaceuticals']
                    ],
                    [
                        'name' => 'Dahej',
                        'slug' => 'pharma-dahej',
                        'clients' => ['SPC Lifesciences', 'Tatva Chintan Pharma', 'Glenmark Pharmaceuticals', 'Aarti Drugs Ltd']
                    ],
                    [
                        'name' => 'Halol',
                        'slug' => 'pharma-halol',
                        'clients' => ['Sun Pharma Halol', 'Vital Laboratories', 'Alembic Pharmaceuticals']
                    ],
                    [
                        'name' => 'Vapi & Ankleshwar',
                        'slug' => 'pharma-vapi-ankleshwar',
                        'clients' => ['Unichem Labs', 'Alkem Laboratories', 'Micro Labs', 'Unique Biotech', 'Hikal Ltd']
                    ]
                ]
            ],
            [
                'name' => 'Textile Industry',
                'slug' => 'textile-industry',
                'subcategories' => [
                    [
                        'name' => 'Ahmedabad',
                        'slug' => 'textile-ahmedabad',
                        'clients' => ['Arvind Mills', 'Ashima Ltd', 'Nandan Denim', 'Sintex Industries']
                    ],
                    [
                        'name' => 'Surat & Pan India',
                        'slug' => 'textile-surat-pan-india',
                        'clients' => ['Garden Silk Mills', 'Welspun India', 'Raymond Ltd', 'Vardhman Textiles', 'Sutlej Textiles']
                    ]
                ]
            ],
            [
                'name' => 'Engineering Industry',
                'slug' => 'engineering-industry',
                'subcategories' => [
                    [
                        'name' => 'Ahmedabad & Sanand',
                        'slug' => 'eng-ahmedabad-sanand',
                        'clients' => ['AIA Engineering', 'Elecon Engineering', 'Jyoti CNC Automation', 'Rolex Rings', 'L&T Heavy Engineering']
                    ],
                    [
                        'name' => 'Vadodara & Rajkot',
                        'slug' => 'eng-vadodara-rajkot',
                        'clients' => ['Inox India', 'GMM Pfaudler', 'Banco Products', 'Falcon Pumps', 'Captain Tractors']
                    ]
                ]
            ],
            [
                'name' => 'Ceramic Industry',
                'slug' => 'ceramic-industry',
                'subcategories' => [
                    [
                        'name' => 'Morbi Hub',
                        'slug' => 'ceramic-morbi-hub',
                        'clients' => ['Simpolo Ceramics', 'Kajaria Ceramics', 'Somany Ceramics', 'Cera Sanitaryware', 'Asian Granito India']
                    ],
                    [
                        'name' => 'Himmatnagar & Kadi',
                        'slug' => 'ceramic-himmatnagar-kadi',
                        'clients' => ['Nitco Tiles', 'Qutone Ceramics', 'Orientbell Tiles']
                    ]
                ]
            ],
            [
                'name' => 'Paper Industry',
                'slug' => 'paper-industry',
                'subcategories' => [
                    [
                        'name' => 'Vapi & South Gujarat',
                        'slug' => 'paper-vapi-south-gujarat',
                        'clients' => ['JK Paper Ltd', 'West Coast Paper', 'ITC Paperboards', 'Century Pulp & Paper', 'Emami Paper Mills']
                    ]
                ]
            ],
            [
                'name' => 'Electrical Industry',
                'slug' => 'electrical-industry',
                'subcategories' => [
                    [
                        'name' => 'Vadodara & Halol',
                        'slug' => 'elec-vadodara-halol',
                        'clients' => ['Polycab India', 'Havells India', 'RR Kabel', 'Finolex Cables', 'Schneider Electric', 'KEI Industries']
                    ]
                ]
            ],
            [
                'name' => 'Food Industry',
                'slug' => 'food-industry',
                'subcategories' => [
                    [
                        'name' => 'Gujarat & Pan India',
                        'slug' => 'food-gujarat-pan-india',
                        'clients' => ['Amul Dairy (GCMMF)', 'Balaji Wafers', 'Vadilal Industries', 'Adani Wilmar', 'Gopal Snacks', 'Havmor Ice Cream']
                    ]
                ]
            ],
            [
                'name' => 'Polymer & Plastic Industries',
                'slug' => 'polymer-plastic-industries',
                'subcategories' => [
                    [
                        'name' => 'Ahmedabad, Daman & Silvassa',
                        'slug' => 'plastic-ahmedabad-daman-silvassa',
                        'clients' => ['Astral Pipes', 'Supreme Industries', 'Nilkamal Limited', 'Prince Pipes', 'Finolex Plasson', 'Time Technoplast']
                    ]
                ]
            ],
            [
                'name' => 'Chemical Industries',
                'slug' => 'chemical-industries',
                'subcategories' => [
                    [
                        'name' => 'Dahej, Ankleshwar & Vapi',
                        'slug' => 'chem-dahej-ankleshwar-vapi',
                        'clients' => ['Atul Limited', 'Deepak Nitrite', 'Meghmani Organics', 'Gujarat Alkalies (GACL)', 'Aarti Industries', 'Navin Fluorine', 'Bodai Chemicals']
                    ]
                ]
            ]
        ];

        $imgIdx = 0;
        $totalImages = count($clientImages);

        foreach ($sectors as $sector) {
            $cat = ClientCategory::firstOrCreate(
                ['slug' => $sector['slug']],
                ['category_name' => $sector['name']]
            );

            foreach ($sector['subcategories'] as $sub) {
                $subCat = ClientSubCategory::firstOrCreate(
                    [
                        'category_id' => $cat->id,
                        'slug' => $sub['slug']
                    ],
                    [
                        'sub_category' => $sub['name']
                    ]
                );

                foreach ($sub['clients'] as $clientName) {
                    $assignedImg = $totalImages > 0 ? $clientImages[$imgIdx % $totalImages] : null;
                    $imgIdx++;

                    ClientDetails::firstOrCreate(
                        [
                            'category' => $cat->id,
                            'sub_category' => $subCat->id,
                            'logo_name' => $clientName
                        ],
                        [
                            'image' => $assignedImg
                        ]
                    );
                }
            }
        }
    }
}
