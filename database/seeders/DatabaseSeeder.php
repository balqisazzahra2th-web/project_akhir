<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'balqisazzahra2th@gmail.com'],
            [
                'name' => 'Admin Balqis',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
            ]
        );
    }
}
