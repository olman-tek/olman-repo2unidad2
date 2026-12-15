<?php

namespace Database\Seeders;

use App\Models\Auto;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email'    => 'admin@example.com',
                'password' => Hash::make('12345678'),
            ]
        );

        Auto::factory()->count(10)->create();
    }
}