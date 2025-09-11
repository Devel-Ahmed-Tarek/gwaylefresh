<?php
namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run seeders in order
        $this->call([
            AdminRolePermissionSeeder::class, // يجب أن يكون أولاً لإنشاء الأدوار والصلاحيات
            AdminSeeder::class,
            UserSeeder::class,
            TestDataSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            BoxSeeder::class,
            BoxSizeSeeder::class,
            DeliveryZoneSeeder::class,
        ]);

        // Create test user
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}