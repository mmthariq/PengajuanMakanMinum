<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder dalam urutan yang benar untuk menghindari error
        $this->call([
            RoleSeeder::class,
            SubmissionStatusSeeder::class,
            DepartmentSeeder::class,
            UserSeeder::class, // UserSeeder dipanggil terakhir
        ]);
    }
}
