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
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'ianchw03@gmail.com'],
            [
                'name' => 'System Admin',
                'password' => bcrypt('jpnsreport123'),
                'role' => 'admin',
                'position' => 'Admin',
                'unit' => 'Semua Unit',
            ]
        );

        $staffMembers = [
            ['name' => 'TUAN HAJI FARID BIN OTHMAN', 'position' => 'KETUA PENOLONG PENGARAH', 'unit' => 'Semua Unit'],
            ['name' => 'ENCIK JULAI BIN DAVID JIPIN @ GIPIN', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'ENCIK DESMON AK SANDUM', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'ENCIK ROSLE BIN AGALI AMAT', 'position' => 'PEMBANTU TADBIR (PERKERANIAN/OPERASI)', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'CIK SITI HAIRIN @AYU SUZAIMI BT DATU OKAR', 'position' => 'PEMBANTU TADBIR', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'PUAN NURIMAH BTE SAMAT', 'position' => 'PENYELIA ASRAMA', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'ENCIK AL-KAUSAR MALAKALU ISMAIL', 'position' => 'JURUTEKNIK KOMPUTER KANAN', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'ENCIK NENRIDDY BIN TERAMAN', 'position' => 'PEMANDU KENDERAAN', 'unit' => 'Unit Dasar dan Latihan'],
            ['name' => 'PUAN JC JANE CANISIUS JAMES', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Pengintegrasian Teknologi Pendidikan'],
            ['name' => 'PUAN PAWASIA BINTI BAHA', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Pengintegrasian Teknologi Pendidikan'],
            ['name' => 'ENCIK SOENIZAL BIN AWANG MOKHTAR', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Pembangunan Bahan Pembelajaran'],
            ['name' => 'PUAN CORNELIA AUDREY MUDI', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Pembangunan Bahan Pembelajaran'],
            ['name' => 'ENCIK RAZMEH BIN RAHMAN @ ABD. RAHMAN', 'position' => 'PENOLONG PENGARAH', 'unit' => 'Unit Pelantar Pendidikan'],
        ];

        foreach ($staffMembers as $staff) {
            // Create a dummy email based on name
            $emailPrefix = strtolower(explode(' ', trim(preg_replace('/[^A-Za-z0-9 ]/', '', $staff['name'])))[1] ?? 'staff');
            $email = $emailPrefix . rand(10,99) . '@moe.gov.my';

            User::firstOrCreate(
                ['name' => $staff['name']],
                [
                    'email' => $email,
                    'password' => bcrypt('password123'),
                    'role' => 'staff',
                    'position' => $staff['position'],
                    'unit' => $staff['unit'],
                ]
            );
        }
    }
}
