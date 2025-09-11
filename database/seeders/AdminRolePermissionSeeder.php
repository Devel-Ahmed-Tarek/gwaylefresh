<?php
namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الصلاحيات
        $permissions = [
            // إدارة الطلبات
            'orders.view',
            'orders.create',
            'orders.edit',
            'orders.delete',
            'orders.update_status',
            'orders.update_type',
            'orders.print',
            'orders.statistics',
            'orders.quick_create',

            // إدارة المنتجات
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',

            // إدارة البوكسات
            'boxes.view',
            'boxes.create',
            'boxes.edit',
            'boxes.delete',

            // إدارة العملاء
            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',

            // إدارة المناطق
            'delivery_zones.view',
            'delivery_zones.create',
            'delivery_zones.edit',
            'delivery_zones.delete',

            // إدارة الأدمن
            'admins.view',
            'admins.create',
            'admins.edit',
            'admins.delete',

            // إدارة الأدوار والصلاحيات
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',

            // إدارة التقارير
            'reports.view',
            'reports.export',

            // إدارة الإعدادات
            'settings.view',
            'settings.edit',
        ];

        // إنشاء الصلاحيات
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => 'admin',
            ]);
        }

        // إنشاء الأدوار
        $roles = [
            'super_admin' => [
                'name'        => 'مدير عام',
                'permissions' => $permissions, // جميع الصلاحيات
            ],
            'manager'     => [
                'name'        => 'مدير',
                'permissions' => [
                    'orders.view', 'orders.create', 'orders.edit', 'orders.update_status', 'orders.update_type', 'orders.print', 'orders.statistics', 'orders.quick_create',
                    'products.view', 'products.create', 'products.edit',
                    'boxes.view', 'boxes.create', 'boxes.edit',
                    'customers.view', 'customers.create', 'customers.edit',
                    'delivery_zones.view', 'delivery_zones.create', 'delivery_zones.edit',
                    'reports.view', 'reports.export',
                ],
            ],
            'operator'    => [
                'name'        => 'مشغل',
                'permissions' => [
                    'orders.view', 'orders.create', 'orders.edit', 'orders.update_status', 'orders.print', 'orders.quick_create',
                    'products.view',
                    'boxes.view',
                    'customers.view',
                    'delivery_zones.view',
                ],
            ],
            'viewer'      => [
                'name'        => 'مشاهد',
                'permissions' => [
                    'orders.view', 'orders.print',
                    'products.view',
                    'boxes.view',
                    'customers.view',
                    'delivery_zones.view',
                    'reports.view',
                ],
            ],
        ];

        // إنشاء الأدوار وتعيين الصلاحيات
        foreach ($roles as $roleKey => $roleData) {
            $role = Role::firstOrCreate([
                'name'       => $roleKey,
                'guard_name' => 'admin',
            ]);

            // تعيين الصلاحيات للدور
            $role->syncPermissions($roleData['permissions']);
        }

        // إنشاء أدمن افتراضي
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'admin@gwaylefresh.com'],
            [
                'name'      => 'مدير عام',
                'password'  => bcrypt('password123'),
                'phone'     => '01234567890',
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        // تعيين دور مدير عام للأدمن الافتراضي
        $superAdmin->assignRole('super_admin');

        // إنشاء أدمنين إضافيين للاختبار
        $manager = Admin::firstOrCreate(
            ['email' => 'manager@gwaylefresh.com'],
            [
                'name'      => 'مدير المبيعات',
                'password'  => bcrypt('password123'),
                'phone'     => '01234567891',
                'role'      => 'manager',
                'is_active' => true,
            ]
        );
        $manager->assignRole('manager');

        $operator = Admin::firstOrCreate(
            ['email' => 'operator@gwaylefresh.com'],
            [
                'name'      => 'مشغل النظام',
                'password'  => bcrypt('password123'),
                'phone'     => '01234567892',
                'role'      => 'operator',
                'is_active' => true,
            ]
        );
        $operator->assignRole('operator');

        $this->command->info('تم إنشاء الأدوار والصلاحيات بنجاح!');
        $this->command->info('الأدمن الافتراضي: admin@gwaylefresh.com / password123');
        $this->command->info('المدير: manager@gwaylefresh.com / password123');
        $this->command->info('المشغل: operator@gwaylefresh.com / password123');
    }
}