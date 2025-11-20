<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat beberapa departemen contoh
        Department::create(['name' => 'Departemen IT']);
        Department::create(['name' => 'Departemen Pemasaran']);
        Department::create(['name' => 'Departemen Keuangan']);
    }
}
