<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jatimprivatestay.com'],
            [
                'name' => 'Admin JatimPrivateStay',
                'status' => 'active',
                'role' => 'admin',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
