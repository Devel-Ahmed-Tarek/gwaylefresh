<?php
namespace Database\Seeders;

use App\Models\DeliveryZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createUsers();
        $this->createDeliveryZones();
    }

    private function createUsers(): void
    {
        $users = [
            [
                'name'     => 'أحمد محمد',
                'email'    => 'ahmed@example.com',
                'password' => Hash::make('password'),
                // 'phone' => '01234567890',
            ],
            [
                'name'     => 'فاطمة علي',
                'email'    => 'fatima@example.com',
                'password' => Hash::make('password'),
                // 'phone' => '01234567891',
            ],
            [
                'name'     => 'محمد أحمد',
                'email'    => 'mohamed@example.com',
                'password' => Hash::make('password'),
                // 'phone' => '01234567892',
            ],
            [
                'name'     => 'عائشة حسن',
                'email'    => 'aisha@example.com',
                'password' => Hash::make('password'),
                // 'phone' => '01234567893',
            ],
            [
                'name'     => 'علي محمود',
                'email'    => 'ali@example.com',
                'password' => Hash::make('password'),
                // 'phone' => '01234567894',
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }

    private function createDeliveryZones(): void
    {
        $zones = [
            [
                'name_ar'               => 'القاهرة الوسطى',
                'name_en'               => 'Central Cairo',
                'description_ar'        => 'منطقة وسط القاهرة',
                'description_en'        => 'Central Cairo area',
                'areas'                 => ['وسط البلد', 'التحرير', 'الزمالك', 'مصر الجديدة'],
                'delivery_type'         => 'instant',
                'delivery_days'         => [1, 2, 3, 4, 5, 6, 7], // كل الأيام
                'delivery_start_time'   => '08:00',
                'delivery_end_time'     => '22:00',
                'delivery_fee'          => 15.00,
                'min_order_amount'      => 100.00,
                'delivery_time_minutes' => 30,
                'is_active'             => true,
            ],
            [
                'name_ar'               => 'الجيزة',
                'name_en'               => 'Giza',
                'description_ar'        => 'محافظة الجيزة',
                'description_en'        => 'Giza Governorate',
                'areas'                 => ['الدقي', 'المهندسين', 'الهرم', 'العجوزة'],
                'delivery_type'         => 'instant',
                'delivery_days'         => [1, 2, 3, 4, 5, 6, 7],
                'delivery_start_time'   => '09:00',
                'delivery_end_time'     => '21:00',
                'delivery_fee'          => 20.00,
                'min_order_amount'      => 150.00,
                'delivery_time_minutes' => 45,
                'is_active'             => true,
            ],
            [
                'name_ar'               => 'المعادي',
                'name_en'               => 'Maadi',
                'description_ar'        => 'منطقة المعادي',
                'description_en'        => 'Maadi area',
                'areas'                 => ['المعادي', 'المعادي الجديدة', 'طرة'],
                'delivery_type'         => 'scheduled',
                'delivery_days'         => [1, 2, 3, 4, 5, 6],
                'delivery_start_time'   => '10:00',
                'delivery_end_time'     => '20:00',
                'delivery_fee'          => 25.00,
                'min_order_amount'      => 200.00,
                'delivery_time_minutes' => 60,
                'is_active'             => true,
            ],
            [
                'name_ar'               => 'مدينة نصر',
                'name_en'               => 'Nasr City',
                'description_ar'        => 'منطقة مدينة نصر',
                'description_en'        => 'Nasr City area',
                'areas'                 => ['مدينة نصر', 'الرحاب', 'التجمع'],
                'delivery_type'         => 'instant',
                'delivery_days'         => [1, 2, 3, 4, 5, 6, 7],
                'delivery_start_time'   => '08:00',
                'delivery_end_time'     => '22:00',
                'delivery_fee'          => 18.00,
                'min_order_amount'      => 120.00,
                'delivery_time_minutes' => 40,
                'is_active'             => true,
            ],
            [
                'name_ar'               => 'الهرم',
                'name_en'               => 'Pyramids',
                'description_ar'        => 'منطقة الهرم',
                'description_en'        => 'Pyramids area',
                'areas'                 => ['الهرم', 'كفر طهرمس', 'أبو رواش'],
                'delivery_type'         => 'scheduled',
                'delivery_days'         => [1, 2, 3, 4, 5],
                'delivery_start_time'   => '09:00',
                'delivery_end_time'     => '18:00',
                'delivery_fee'          => 30.00,
                'min_order_amount'      => 250.00,
                'delivery_time_minutes' => 90,
                'is_active'             => true,
            ],
        ];

        foreach ($zones as $zoneData) {
            DeliveryZone::firstOrCreate(
                ['name_ar' => $zoneData['name_ar']],
                $zoneData
            );
        }
    }
}
