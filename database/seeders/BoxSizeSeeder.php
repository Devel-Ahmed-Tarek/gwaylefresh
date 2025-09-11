<?php
namespace Database\Seeders;

use App\Models\Box;
use App\Models\BoxSize;
use Illuminate\Database\Seeder;

class BoxSizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء أحجام افتراضية لكل صندوق موجود
        $boxes = Box::all();

        foreach ($boxes as $box) {
            // إنشاء 4 أحجام لكل صندوق
            $sizes = [
                [
                    'size_name'         => 'صغير',
                    'size_code'         => 'small',
                    'price'             => 50.00,
                    'sale_price'        => null,
                    'weight_multiplier' => 0.5,
                    'total_weight'      => 2.5,
                    'weight_unit'       => 'kg',
                    'description_ar'    => 'صندوق صغير مناسب للاستخدام اليومي',
                    'description_en'    => 'Small box perfect for daily use',
                    'sort_order'        => 1,
                    'is_active'         => true,
                    'is_featured'       => false,
                ],
                [
                    'size_name'         => 'متوسط',
                    'size_code'         => 'medium',
                    'price'             => 75.00,
                    'sale_price'        => null,
                    'weight_multiplier' => 1.0,
                    'total_weight'      => 5.0,
                    'weight_unit'       => 'kg',
                    'description_ar'    => 'صندوق متوسط مناسب للعائلات الصغيرة',
                    'description_en'    => 'Medium box perfect for small families',
                    'sort_order'        => 2,
                    'is_active'         => true,
                    'is_featured'       => true,
                ],
                [
                    'size_name'         => 'كبير',
                    'size_code'         => 'large',
                    'price'             => 100.00,
                    'sale_price'        => null,
                    'weight_multiplier' => 1.5,
                    'total_weight'      => 7.5,
                    'weight_unit'       => 'kg',
                    'description_ar'    => 'صندوق كبير مناسب للعائلات الكبيرة',
                    'description_en'    => 'Large box perfect for big families',
                    'sort_order'        => 3,
                    'is_active'         => true,
                    'is_featured'       => false,
                ],
                [
                    'size_name'         => 'كبير جداً',
                    'size_code'         => 'extra_large',
                    'price'             => 150.00,
                    'sale_price'        => null,
                    'weight_multiplier' => 2.0,
                    'total_weight'      => 10.0,
                    'weight_unit'       => 'kg',
                    'description_ar'    => 'صندوق كبير جداً مناسب للاستخدام التجاري',
                    'description_en'    => 'Extra large box perfect for commercial use',
                    'sort_order'        => 4,
                    'is_active'         => true,
                    'is_featured'       => false,
                ],
            ];

            foreach ($sizes as $sizeData) {
                $sizeData['box_id'] = $box->id;
                BoxSize::create($sizeData);
            }
        }
    }
}
