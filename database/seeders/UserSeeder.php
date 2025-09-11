<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'أحمد محمد',
                // 'phone'    => '01010101010',
                'email'    => 'ahmed@example.com',
                'password' => Hash::make('password'),
            ],
            [
                // 'phone'    => '01010101010',
                'name'     => 'فاطمة علي',
                'email'    => 'fatima@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'محمد حسن',
                // 'phone'    => '01010101010',
                'email'    => 'mohamed@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'سارة أحمد',
                'email'    => 'sara@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'علي محمود',
                // 'phone'    => '01010101010',
                'email'    => 'ali@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'نور الدين',
                // 'phone'    => '01010101010',
                'email'    => 'nour@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'مريم سعد',
                // 'phone'    => '01010101010',
                'email'    => 'mariam@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'يوسف كمال',
                // 'phone'    => '01010101010',
                'email'    => 'youssef@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'زينب محمود',
                // 'phone'    => '01010101010',
                'email'    => 'zeinab@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'خالد أحمد',
                // 'phone'    => '01010101010',
                'email'    => 'khaled@example.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }
    }
}
