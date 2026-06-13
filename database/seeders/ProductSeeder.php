<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            [
                'seller_id'      => 1,
                'category_id'    => 1,
                'title'          => 'UI Kit Dashboard Pro',
                'description'    => 'Complete UI kit untuk admin dashboard dengan 200+ komponen siap pakai. Mendukung Dark & Light mode.',
                'price'          => 150000,
                'rating'         => 8.7,
                'thumbnail'      => 'thumbnails/uikit-dashboard.jpg',
                'file_path'      => 'files/uikit-dashboard-pro.zip',
                'download_count' => 45,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 1,
                'category_id'    => 5,
                'title'          => 'Flat Icon Pack Vol.1',
                'description'    => 'Koleksi 500+ ikon flat design dalam format SVG dan PNG. Cocok untuk web maupun mobile.',
                'price'          => 75000,
                'rating'         => 7.5,
                'thumbnail'      => 'thumbnails/flat-icon-pack.jpg',
                'file_path'      => 'files/flat-icon-pack-v1.zip',
                'download_count' => 120,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 1,
                'category_id'    => 1,
                'title'          => 'Landing Page UI Template',
                'description'    => 'Template landing page modern dengan 10 variasi section. Format Figma & Adobe XD.',
                'price'          => 99000,
                'rating'         => 6.2,
                'thumbnail'      => 'thumbnails/landing-page-ui.jpg',
                'file_path'      => 'files/landing-page-ui-template.zip',
                'download_count' => 18,
                'status'         => 'inactive',
            ],

            [
                'seller_id'      => 2,
                'category_id'    => 2,
                'title'          => 'Tailwind CSS Component Library',
                'description'    => 'Lebih dari 80 komponen Tailwind CSS yang siap copy-paste. Responsif dan accessible.',
                'price'          => 120000,
                'rating'         => 9.1,
                'thumbnail'      => 'thumbnails/tailwind-components.jpg',
                'file_path'      => 'files/tailwind-component-library.zip',
                'download_count' => 230,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 2,
                'category_id'    => 5,
                'title'          => 'Business Illustration Pack',
                'description'    => 'Set ilustrasi bertema bisnis dan startup dengan 60 scene. Format SVG & PNG.',
                'price'          => 85000,
                'rating'         => 8.0,
                'thumbnail'      => 'thumbnails/business-illustration.jpg',
                'file_path'      => 'files/business-illustration-pack.zip',
                'download_count' => 67,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 2,
                'category_id'    => 4,
                'title'          => 'Flutter E-Commerce Starter Kit',
                'description'    => 'Template aplikasi e-commerce lengkap dengan Flutter. Termasuk halaman produk, cart, dan checkout.',
                'price'          => 350000,
                'rating'         => 8.5,
                'thumbnail'      => 'thumbnails/flutter-ecommerce.jpg',
                'file_path'      => 'files/flutter-ecommerce-starter.zip',
                'download_count' => 89,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 3,
                'category_id'    => 3,
                'title'          => 'Laravel REST API Boilerplate',
                'description'    => 'Starter kit Laravel dengan autentikasi Sanctum, role & permission, dan struktur clean architecture.',
                'price'          => 200000,
                'rating'         => 9.3,
                'thumbnail'      => 'thumbnails/laravel-boilerplate.jpg',
                'file_path'      => 'files/laravel-api-boilerplate.zip',
                'download_count' => 310,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 3,
                'category_id'    => 2,
                'title'          => 'React Component Library',
                'description'    => '50+ komponen React yang reusable. Dibangun dengan TypeScript dan Storybook documentation.',
                'price'          => 175000,
                'rating'         => 7.8,
                'thumbnail'      => 'thumbnails/react-components.jpg',
                'file_path'      => 'files/react-component-library.zip',
                'download_count' => 155,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 3,
                'category_id'    => 3,
                'title'          => 'Node.js Express API Template',
                'description'    => 'Template Express.js dengan JWT auth, middleware logging, dan struktur MVC.',
                'price'          => 130000,
                'rating'         => 6.8,
                'thumbnail'      => 'thumbnails/express-api.jpg',
                'file_path'      => 'files/nodejs-express-api-template.zip',
                'download_count' => 42,
                'status'         => 'active',
            ],
            [
                'seller_id'      => 3,
                'category_id'    => 4,
                'title'          => 'React Native Dashboard Template',
                'description'    => 'Template dashboard mobile dengan React Native. Kompatibel iOS & Android.',
                'price'          => 250000,
                'rating'         => 8.2,
                'thumbnail'      => 'thumbnails/rn-dashboard.jpg',
                'file_path'      => 'files/react-native-dashboard.zip',
                'download_count' => 73,
                'status'         => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
