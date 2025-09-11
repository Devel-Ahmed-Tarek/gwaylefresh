<?php
namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name'      => 'المدير الرئيسي',
                'email'     => 'admin@gwaylefresh.com',
                'password'  => Hash::make('admin123'),
                'phone'     => '01234567890',
                'role'      => 'super_admin',
                'is_active' => true,
            ],
            [
                'name'      => 'مدير المبيعات',
                'email'     => 'sales@gwaylefresh.com',
                'password'  => Hash::make('sales123'),
                'phone'     => '01234567891',
                'role'      => 'manager',
                'is_active' => true,
            ],
            [
                'name'      => 'مدير المستودع',
                'email'     => 'warehouse@gwaylefresh.com',
                'password'  => Hash::make('warehouse123'),
                'phone'     => '01234567892',
                'role'      => 'manager',
                'is_active' => true,
            ],
        ];

        foreach ($admins as $adminData) {
            $admin = Admin::firstOrCreate(
                ['email' => $adminData['email']],
                $adminData
            );

            // تعيين الدور إذا لم يكن موجوداً
            if (! $admin->hasRole($adminData['role'])) {
                $admin->assignRole($adminData['role']);
            }
        }
    }
}
