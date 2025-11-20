<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat data peran (roles)
        Role::create(['name' => 'Admin']);
        Role::create(['name' => 'Kepala Departemen']);
        Role::create(['name' => 'Pegawai']);
    }
}
