<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PageSeo;

class PageSeoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'page_name' => 'about_us',
                'page_label' => 'About Us',
                'meta_title' => 'About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer',
                'meta_description' => 'Learn about B.R. Equipments Pvt Ltd, India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.',
                'meta_keywords' => 'hydraulic goods lift manufacturer, industrial lifts India, goods elevator manufacturer, B.R. Equipments Pvt Ltd, heavy duty lifts',
                'canonical_url' => url('/about_us'),
                'og_title' => 'About B. R. Equipments Pvt Ltd | Hydraulic Goods Lift Manufacturer',
                'og_description' => 'Learn about B.R. Equipments Pvt Ltd, India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.',
            ],
            [
                'page_name' => 'home',
                'page_label' => 'Home Page',
                'meta_title' => 'B. R. Equipments Pvt. Ltd.® | Industrial Hydraulic Goods Lifts',
                'meta_description' => 'Manufacturer and supplier of heavy-duty industrial hydraulic goods lifts, vertical material lifts, and bespoke lifting solutions across India since 1994.',
                'meta_keywords' => 'hydraulic goods lift, industrial lift, material lift, cargo lift, vertical lift manufacturer',
                'canonical_url' => url('/'),
                'og_title' => 'B. R. Equipments Pvt. Ltd.® | Industrial Hydraulic Goods Lifts',
                'og_description' => 'Manufacturer and supplier of heavy-duty industrial hydraulic goods lifts, vertical material lifts, and bespoke lifting solutions across India since 1994.',
            ],
            [
                'page_name' => 'our_clients',
                'page_label' => 'Our Clients',
                'meta_title' => 'Our Prestigious Clients | B. R. Equipments Pvt Ltd',
                'meta_description' => 'Explore our wide portfolio of satisfied corporate and industrial clients using B.R. Equipments hydraulic goods lifts across various industrial sectors.',
                'meta_keywords' => 'clients, industrial clients, hydraulic lift customers, client portfolio',
                'canonical_url' => url('/our_clients/automobile-sector'),
                'og_title' => 'Our Prestigious Clients | B. R. Equipments Pvt Ltd',
                'og_description' => 'Explore our wide portfolio of satisfied corporate and industrial clients using B.R. Equipments hydraulic goods lifts across various industrial sectors.',
            ],
            [
                'page_name' => 'image_gallery',
                'page_label' => 'Media & Gallery',
                'meta_title' => 'Product Gallery & Installations | B. R. Equipments Pvt Ltd',
                'meta_description' => 'Browse through photos of our heavy-duty hydraulic goods lifts, custom installations, manufacturing plant, and industrial engineering projects.',
                'meta_keywords' => 'hydraulic lift photos, goods lift installations, industrial lift gallery',
                'canonical_url' => url('/image_gallery'),
                'og_title' => 'Product Gallery & Installations | B. R. Equipments Pvt Ltd',
                'og_description' => 'Browse through photos of our heavy-duty hydraulic goods lifts, custom installations, manufacturing plant, and industrial engineering projects.',
            ],
            [
                'page_name' => 'contact_us',
                'page_label' => 'Contact Us',
                'meta_title' => 'Contact B. R. Equipments Pvt Ltd | Get Lift Quotation & Support',
                'meta_description' => 'Get in touch with B.R. Equipments Pvt Ltd for custom hydraulic goods lift inquiries, price quotes, technical specifications, and maintenance support.',
                'meta_keywords' => 'contact B.R. Equipments, hydraulic lift quote, goods lift manufacturer contact',
                'canonical_url' => url('/contact_us'),
                'og_title' => 'Contact B. R. Equipments Pvt Ltd | Get Lift Quotation & Support',
                'og_description' => 'Get in touch with B.R. Equipments Pvt Ltd for custom hydraulic goods lift inquiries, price quotes, technical specifications, and maintenance support.',
            ],
        ];

        foreach ($pages as $page) {
            PageSeo::updateOrCreate(
                ['page_name' => $page['page_name']],
                $page
            );
        }

        // Clean up any product entries from page_seos
        PageSeo::whereIn('page_name', ['hydraulic-goods-lift', 'products'])->delete();
    }
}
