<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Position;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PositionSeeder::class,
            EmployeeSeeder::class,
            UserSeeder::class,
        ]);

        // FACTORY
            Position::factory()->count(5)->create();
    }
}
