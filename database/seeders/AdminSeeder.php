<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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
                'role' => 'admin',
                'password' => 'admin12345',
            ]
        );
    }
}
