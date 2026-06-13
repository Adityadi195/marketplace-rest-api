<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'UI Design',
                'description' => 'Template, UI kit, dan komponen desain antarmuka pengguna',
                'icon'        => 'palette',
            ],
            [
                'name'        => 'Frontend',
                'description' => 'Library, template, dan komponen berbasis HTML, CSS, dan JavaScript',
                'icon'        => 'code',
            ],
            [
                'name'        => 'Backend',
                'description' => 'Script, API starter kit, dan tools untuk pengembangan server-side',
                'icon'        => 'server',
            ],
            [
                'name'        => 'Mobile Development',
                'description' => 'Template Flutter, React Native, dan asset untuk aplikasi mobile',
                'icon'        => 'smartphone',
            ],
            [
                'name'        => 'Illustration',
                'description' => 'Aset ilustrasi, ikon, dan grafis vektor siap pakai',
                'icon'        => 'image',
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::create($category);
        }
    }
}

