<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@redbarber.test'],
            [
                'name' => 'Admin Red Barber',
                'phone' => '081234567890',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );
    }
}
