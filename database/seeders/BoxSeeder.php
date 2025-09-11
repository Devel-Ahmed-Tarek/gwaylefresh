<?php
namespace Database\Seeders;

use App\Models\Box;
use App\Models\BoxItem;
use App\Models\BoxSize;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BoxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createCategories();
        $this->createProducts();
        $this->createBoxes();
        $this->createBoxSizes();
        $this->createBoxItems();
    }

    private function createCategories(): void
    {
        $categories = [
            [
                'name_ar'        => 'فواكه طازجة',
                'name_en'        => 'Fresh Fruits',
                'slug'           => 'fresh-fruits',
                'description_ar' => 'فواكه طازجة ومتنوعة',
                'description_en' => 'Fresh and diverse fruits',
                'image'          => 'uploads/categories/fruits.jpg',
                'is_active'      => true,
                'sort_order'     => 1,
            ],
            [
                'name_ar'        => 'خضروات طازجة',
                'name_en'        => 'Fresh Vegetables',
                'slug'           => 'fresh-vegetables',
                'description_ar' => 'خضروات طازجة ومتنوعة',
                'description_en' => 'Fresh and diverse vegetables',
                'image'          => 'uploads/categories/vegetables.jpg',
                'is_active'      => true,
                'sort_order'     => 2,
            ],
            [
                'name_ar'        => 'أعشاب طازجة',
                'name_en'        => 'Fresh Herbs',
                'slug'           => 'fresh-herbs',
                'description_ar' => 'أعشاب طازجة ومتنوعة',
                'description_en' => 'Fresh and diverse herbs',
                'image'          => 'uploads/categories/herbs.jpg',
                'is_active'      => true,
                'sort_order'     => 3,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }
    }

    private function createProducts(): void
    {
        $products = [
            // فواكه
            [
                'name_ar'         => 'تفاح أحمر',
                'name_en'         => 'Red Apple',
                'slug'            => 'red-apple',
                'description_ar'  => 'تفاح أحمر طازج وحلو',
                'description_en'  => 'Fresh and sweet red apple',
                'category_id'     => Category::where('slug', 'fresh-fruits')->first()->id,
                'price'           => 25.00,
                'sale_price'      => 20.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/apple.jpg',
                'is_active'       => true,
                'is_featured'     => true,
                'sort_order'      => 1,
            ],
            [
                'name_ar'         => 'موز',
                'name_en'         => 'Banana',
                'slug'            => 'banana',
                'description_ar'  => 'موز طازج وحلو',
                'description_en'  => 'Fresh and sweet banana',
                'category_id'     => Category::where('slug', 'fresh-fruits')->first()->id,
                'price'           => 15.00,
                'sale_price'      => 12.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/banana.jpg',
                'is_active'       => true,
                'is_featured'     => true,
                'sort_order'      => 2,
            ],
            [
                'name_ar'         => 'برتقال',
                'name_en'         => 'Orange',
                'slug'            => 'orange',
                'description_ar'  => 'برتقال طازج وعصيري',
                'description_en'  => 'Fresh and juicy orange',
                'category_id'     => Category::where('slug', 'fresh-fruits')->first()->id,
                'price'           => 18.00,
                'sale_price'      => 15.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/orange.jpg',
                'is_active'       => true,
                'is_featured'     => false,
                'sort_order'      => 3,
            ],
            // خضروات
            [
                'name_ar'         => 'طماطم',
                'name_en'         => 'Tomato',
                'slug'            => 'tomato',
                'description_ar'  => 'طماطم طازجة وحمراء',
                'description_en'  => 'Fresh and red tomato',
                'category_id'     => Category::where('slug', 'fresh-vegetables')->first()->id,
                'price'           => 12.00,
                'sale_price'      => 10.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/tomato.jpg',
                'is_active'       => true,
                'is_featured'     => true,
                'sort_order'      => 4,
            ],
            [
                'name_ar'         => 'خيار',
                'name_en'         => 'Cucumber',
                'slug'            => 'cucumber',
                'description_ar'  => 'خيار طازج ومقرمش',
                'description_en'  => 'Fresh and crispy cucumber',
                'category_id'     => Category::where('slug', 'fresh-vegetables')->first()->id,
                'price'           => 8.00,
                'sale_price'      => 6.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/cucumber.jpg',
                'is_active'       => true,
                'is_featured'     => false,
                'sort_order'      => 5,
            ],
            [
                'name_ar'         => 'جزر',
                'name_en'         => 'Carrot',
                'slug'            => 'carrot',
                'description_ar'  => 'جزر طازج وحلو',
                'description_en'  => 'Fresh and sweet carrot',
                'category_id'     => Category::where('slug', 'fresh-vegetables')->first()->id,
                'price'           => 10.00,
                'sale_price'      => 8.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 1.0,
                'image'           => 'uploads/products/carrot.jpg',
                'is_active'       => true,
                'is_featured'     => false,
                'sort_order'      => 6,
            ],
            // أعشاب
            [
                'name_ar'         => 'بقدونس',
                'name_en'         => 'Parsley',
                'slug'            => 'parsley',
                'description_ar'  => 'بقدونس طازج وأخضر',
                'description_en'  => 'Fresh and green parsley',
                'category_id'     => Category::where('slug', 'fresh-herbs')->first()->id,
                'price'           => 5.00,
                'sale_price'      => 4.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 0.1,
                'image'           => 'uploads/products/parsley.jpg',
                'is_active'       => true,
                'is_featured'     => false,
                'sort_order'      => 7,
            ],
            [
                'name_ar'         => 'كزبرة',
                'name_en'         => 'Coriander',
                'slug'            => 'coriander',
                'description_ar'  => 'كزبرة طازجة وأخضر',
                'description_en'  => 'Fresh and green coriander',
                'category_id'     => Category::where('slug', 'fresh-herbs')->first()->id,
                'price'           => 5.00,
                'sale_price'      => 4.00,
                'unit'            => 'كيلو',
                'weight_per_unit' => 0.1,
                'image'           => 'uploads/products/coriander.jpg',
                'is_active'       => true,
                'is_featured'     => false,
                'sort_order'      => 8,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }
    }

    private function createBoxes(): void
    {
        $boxes = [
            [
                'name_ar'        => 'بوكس الفواكه الطازجة',
                'name_en'        => 'Fresh Fruits Box',
                'slug'           => 'fresh-fruits-box',
                'description_ar' => 'بوكس يحتوي على فواكه طازجة ومتنوعة',
                'description_en' => 'Box containing fresh and diverse fruits',
                'image'          => 'uploads/boxes/fruits-box.jpg',
                'gallery'        => ['uploads/boxes/fruits-box-1.jpg', 'uploads/boxes/fruits-box-2.jpg'],
                'is_active'      => true,
                'is_featured'    => true,
                'sort_order'     => 1,
                'default_items'  => ['تفاح أحمر', 'موز', 'برتقال'],
            ],
            [
                'name_ar'        => 'بوكس الخضروات الطازجة',
                'name_en'        => 'Fresh Vegetables Box',
                'slug'           => 'fresh-vegetables-box',
                'description_ar' => 'بوكس يحتوي على خضروات طازجة ومتنوعة',
                'description_en' => 'Box containing fresh and diverse vegetables',
                'image'          => 'uploads/boxes/vegetables-box.jpg',
                'gallery'        => ['uploads/boxes/vegetables-box-1.jpg', 'uploads/boxes/vegetables-box-2.jpg'],
                'is_active'      => true,
                'is_featured'    => true,
                'sort_order'     => 2,
                'default_items'  => ['طماطم', 'خيار', 'جزر'],
            ],
            [
                'name_ar'        => 'بوكس الأعشاب الطازجة',
                'name_en'        => 'Fresh Herbs Box',
                'slug'           => 'fresh-herbs-box',
                'description_ar' => 'بوكس يحتوي على أعشاب طازجة ومتنوعة',
                'description_en' => 'Box containing fresh and diverse herbs',
                'image'          => 'uploads/boxes/herbs-box.jpg',
                'gallery'        => ['uploads/boxes/herbs-box-1.jpg', 'uploads/boxes/herbs-box-2.jpg'],
                'is_active'      => true,
                'is_featured'    => false,
                'sort_order'     => 3,
                'default_items'  => ['بقدونس', 'كزبرة'],
            ],
        ];

        foreach ($boxes as $boxData) {
            // Convert default_items array to JSON string
            if (isset($boxData['default_items'])) {
                $boxData['default_items'] = json_encode($boxData['default_items']);
            }

            Box::firstOrCreate(
                ['slug' => $boxData['slug']],
                $boxData
            );
        }
    }

    private function createBoxSizes(): void
    {
        $boxSizes = [
            // بوكس الفواكه
            [
                'box_id'            => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'size_code'         => 'small',
                'size_name'         => 'صغير',
                'price'             => 45.00,
                'sale_price'        => 40.00,
                'weight_multiplier' => 0.7,
                'total_weight'      => 2.1,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 1,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'size_code'         => 'medium',
                'size_name'         => 'متوسط',
                'price'             => 65.00,
                'sale_price'        => 55.00,
                'weight_multiplier' => 1.0,
                'total_weight'      => 3.0,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 2,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'size_code'         => 'large',
                'size_name'         => 'كبير',
                'price'             => 85.00,
                'sale_price'        => 75.00,
                'weight_multiplier' => 1.3,
                'total_weight'      => 3.9,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 3,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'size_code'         => 'extra_large',
                'size_name'         => 'كبير جداً',
                'price'             => 110.00,
                'sale_price'        => 95.00,
                'weight_multiplier' => 1.6,
                'total_weight'      => 4.8,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 4,
            ],
            // بوكس الخضروات
            [
                'box_id'            => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'size_code'         => 'small',
                'size_name'         => 'صغير',
                'price'             => 35.00,
                'sale_price'        => 30.00,
                'weight_multiplier' => 0.7,
                'total_weight'      => 2.1,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 1,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'size_code'         => 'medium',
                'size_name'         => 'متوسط',
                'price'             => 50.00,
                'sale_price'        => 45.00,
                'weight_multiplier' => 1.0,
                'total_weight'      => 3.0,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 2,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'size_code'         => 'large',
                'size_name'         => 'كبير',
                'price'             => 65.00,
                'sale_price'        => 55.00,
                'weight_multiplier' => 1.3,
                'total_weight'      => 3.9,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 3,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'size_code'         => 'extra_large',
                'size_name'         => 'كبير جداً',
                'price'             => 80.00,
                'sale_price'        => 70.00,
                'weight_multiplier' => 1.6,
                'total_weight'      => 4.8,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 4,
            ],
            // بوكس الأعشاب
            [
                'box_id'            => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'size_code'         => 'small',
                'size_name'         => 'صغير',
                'price'             => 15.00,
                'sale_price'        => 12.00,
                'weight_multiplier' => 0.7,
                'total_weight'      => 0.14,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 1,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'size_code'         => 'medium',
                'size_name'         => 'متوسط',
                'price'             => 20.00,
                'sale_price'        => 18.00,
                'weight_multiplier' => 1.0,
                'total_weight'      => 0.2,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 2,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'size_code'         => 'large',
                'size_name'         => 'كبير',
                'price'             => 25.00,
                'sale_price'        => 22.00,
                'weight_multiplier' => 1.3,
                'total_weight'      => 0.26,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 3,
            ],
            [
                'box_id'            => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'size_code'         => 'extra_large',
                'size_name'         => 'كبير جداً',
                'price'             => 30.00,
                'sale_price'        => 25.00,
                'weight_multiplier' => 1.6,
                'total_weight'      => 0.32,
                'weight_unit'       => 'kg',
                'is_active'         => true,
                'sort_order'        => 4,
            ],
        ];

        foreach ($boxSizes as $boxSizeData) {
            BoxSize::firstOrCreate(
                [
                    'box_id'    => $boxSizeData['box_id'],
                    'size_code' => $boxSizeData['size_code'],
                ],
                $boxSizeData
            );
        }
    }

    private function createBoxItems(): void
    {
        $boxItems = [
            // بوكس الفواكه - تفاح أحمر
            [
                'box_id'          => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'product_id'      => Product::where('slug', 'red-apple')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.5,
                'weight_per_unit' => 0.3,
                'weight'          => 0.8,
                'weight_unit'     => 'kg',
                'box_price'       => 18.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 15.00, // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 1,
            ],
            // بوكس الفواكه - موز
            [
                'box_id'          => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'product_id'      => Product::where('slug', 'banana')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.3,
                'weight_per_unit' => 0.2,
                'weight'          => 0.5,
                'weight_unit'     => 'kg',
                'box_price'       => 10.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 8.00,  // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 2,
            ],
            // بوكس الفواكه - برتقال
            [
                'box_id'          => Box::where('slug', 'fresh-fruits-box')->first()->id,
                'product_id'      => Product::where('slug', 'orange')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.4,
                'weight_per_unit' => 0.25,
                'weight'          => 0.65,
                'weight_unit'     => 'kg',
                'box_price'       => 12.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 10.00, // سعر مخفض داخل البوكس
                'is_required'     => false,
                'sort_order'      => 3,
            ],
            // بوكس الخضروات - طماطم
            [
                'box_id'          => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'product_id'      => Product::where('slug', 'tomato')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.4,
                'weight_per_unit' => 0.3,
                'weight'          => 0.7,
                'weight_unit'     => 'kg',
                'box_price'       => 8.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 6.00, // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 1,
            ],
            // بوكس الخضروات - خيار
            [
                'box_id'          => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'product_id'      => Product::where('slug', 'cucumber')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.2,
                'weight_per_unit' => 0.15,
                'weight'          => 0.35,
                'weight_unit'     => 'kg',
                'box_price'       => 5.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 4.00, // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 2,
            ],
            // بوكس الخضروات - جزر
            [
                'box_id'          => Box::where('slug', 'fresh-vegetables-box')->first()->id,
                'product_id'      => Product::where('slug', 'carrot')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.3,
                'weight_per_unit' => 0.2,
                'weight'          => 0.5,
                'weight_unit'     => 'kg',
                'box_price'       => 6.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 5.00, // سعر مخفض داخل البوكس
                'is_required'     => false,
                'sort_order'      => 3,
            ],
            // بوكس الأعشاب - بقدونس
            [
                'box_id'          => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'product_id'      => Product::where('slug', 'parsley')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.05,
                'weight_per_unit' => 0.02,
                'weight'          => 0.07,
                'weight_unit'     => 'kg',
                'box_price'       => 3.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 2.50, // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 1,
            ],
            // بوكس الأعشاب - كزبرة
            [
                'box_id'          => Box::where('slug', 'fresh-herbs-box')->first()->id,
                'product_id'      => Product::where('slug', 'coriander')->first()->id,
                'quantity'        => 1.0,
                'base_weight'     => 0.05,
                'weight_per_unit' => 0.02,
                'weight'          => 0.07,
                'weight_unit'     => 'kg',
                'box_price'       => 3.00, // سعر خاص داخل البوكس
                'box_sale_price'  => 2.50, // سعر مخفض داخل البوكس
                'is_required'     => true,
                'sort_order'      => 2,
            ],
        ];

        foreach ($boxItems as $boxItemData) {
            BoxItem::firstOrCreate(
                [
                    'box_id'     => $boxItemData['box_id'],
                    'product_id' => $boxItemData['product_id'],
                ],
                $boxItemData
            );
        }
    }
}
