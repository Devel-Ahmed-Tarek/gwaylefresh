<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name_ar'        => 'فواكه',
                'name_en'        => 'Fruits',
                'slug'           => 'fruits',
                'description_ar' => 'أفضل أنواع الفواكه الطازجة والموسمية',
                'icon'           => 'fas fa-apple-alt',
                'is_active'      => true,
                'sort_order'     => 1,
            ],
            [
                'name_ar'        => 'خضروات',
                'name_en'        => 'Vegetables',
                'slug'           => 'vegetables',
                'description_ar' => 'خضروات طازجة ومتنوعة من أفضل المزارع',
                'icon'           => 'fas fa-carrot',
                'is_active'      => true,
                'sort_order'     => 2,
            ],
            [
                'name_ar'        => 'أعشاب طازجة',
                'name_en'        => 'Fresh Herbs',
                'slug'           => 'fresh-herbs',
                'description_ar' => 'أعشاب طازجة ومجففة للطبخ والعلاج',
                'icon'           => 'fas fa-leaf',
                'is_active'      => true,
                'sort_order'     => 3,
            ],
            [
                'name_ar'        => 'منتجات عضوية',
                'name_en'        => 'Organic Products',
                'slug'           => 'organic-products',
                'description_ar' => 'منتجات عضوية خالية من المبيدات والكيماويات',
                'icon'           => 'fas fa-seedling',
                'is_active'      => true,
                'sort_order'     => 4,
            ],
            [
                'name_ar'        => 'فواكه استوائية',
                'name_en'        => 'Tropical Fruits',
                'slug'           => 'tropical-fruits',
                'description_ar' => 'فواكه استوائية نادرة ومميزة',
                'icon'           => 'fas fa-pineapple',
                'is_active'      => true,
                'sort_order'     => 5,
            ],
            [
                'name_ar'        => 'خضروات ورقية',
                'name_en'        => 'Leafy Vegetables',
                'slug'           => 'leafy-vegetables',
                'description_ar' => 'خضروات ورقية طازجة ومغذية',
                'icon'           => 'fas fa-spa',
                'is_active'      => true,
                'sort_order'     => 6,
            ],
            [
                'name_ar'        => 'فواكه مجففة',
                'name_en'        => 'Dried Fruits',
                'slug'           => 'dried-fruits',
                'description_ar' => 'فواكه مجففة طبيعية بدون إضافات',
                'icon'           => 'fas fa-grape',
                'is_active'      => true,
                'sort_order'     => 7,
            ],
            [
                'name_ar'        => 'خضروات جذرية',
                'name_en'        => 'Root Vegetables',
                'slug'           => 'root-vegetables',
                'description_ar' => 'خضروات جذرية طازجة ومتنوعة',
                'icon'           => 'fas fa-radish',
                'is_active'      => true,
                'sort_order'     => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
