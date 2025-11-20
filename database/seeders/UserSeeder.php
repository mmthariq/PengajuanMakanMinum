<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil role dan department yang sudah dibuat oleh seeder lain
        $roleAdmin = Role::where('name', 'Admin')->firstOrFail();
        $roleDeptHead = Role::where('name', 'Kepala Departemen')->firstOrFail();
        $rolePegawai = Role::where('name', 'Pegawai')->firstOrFail();

        $deptIt = Department::where('name', 'Departemen IT')->firstOrFail();
        
        // Menggunakan transaction untuk memastikan semua data konsisten
        DB::transaction(function () use ($roleAdmin, $roleDeptHead, $rolePegawai, $deptIt) {
            
            // 1. Buat User Admin
            User::create([
                'full_name' => 'Admin Sistem',
                'email' => 'admin@kantor.com',
                'password' => Hash::make('password'),
                'role_id' => $roleAdmin->id,
                'department_id' => $deptIt->id, // Admin ditempatkan di dept IT
            ]);

            // 2. Buat User Kepala Departemen IT
            $kepalaDeptIt = User::create([
                'full_name' => 'Kepala Dept IT',
                'email' => 'kepala.it@kantor.com',
                'password' => Hash::make('password'),
                'role_id' => $roleDeptHead->id,
                'department_id' => $deptIt->id,
            ]);
            // Update tabel department untuk mencatat siapa kepalanya
            $deptIt->head_id = $kepalaDeptIt->id;
            $deptIt->save();


            // 3. Buat User Pegawai IT
            User::create([
                'full_name' => 'Pegawai IT',
                'email' => 'pegawai.it@kantor.com',
                'password' => Hash::make('password'),
                'role_id' => $rolePegawai->id,
                'department_id' => $deptIt->id,
            ]);
        });
    }
}
