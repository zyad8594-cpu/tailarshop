<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password_hash' => Hash::make('password'), // default for testing
            'full_name' => 'مدير النظام',
            'role' => 'مدير',
            'phone' => '0500000000',
            'is_active' => true,
        ]);

        User::create([
            'username' => 'tailor1',
            'password_hash' => Hash::make('password'),
            'full_name' => 'أحمد الخياط',
            'role' => 'خياط',
            'phone' => '0511111111',
            'is_active' => true,
        ]);
    }
}
