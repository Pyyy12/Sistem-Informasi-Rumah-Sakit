<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Medicine;
use Carbon\Carbon;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Data Dokter
        Doctor::create([
            'name' => 'dr. Andi Wijaya, Sp.A',
            'specialist' => 'Spesialis Anak',
            'phone' => '08123456789',
            'email' => 'andi@hospital.com'
        ]);

        Doctor::create([
            'name' => 'dr. Siti Aminah, Sp.PD',
            'specialist' => 'Spesialis Penyakit Dalam',
            'phone' => '08129876543',
            'email' => 'siti@hospital.com'
        ]);

        // 2. Seed Data Pasien
        Patient::create([
            'name' => 'Zulfan Lutfiansyah',
            'nik' => '3171234567890001',
            'gender' => 'L',
            'birth_date' => '2000-01-01',
            'address' => 'Jakarta, Indonesia',
            'phone' => '085711223344'
        ]);

        // 3. Seed Data Obat
        Medicine::create([
            'name' => 'Paracetamol 500mg',
            'type' => 'Tablet',
            'stock' => 100,
            'price' => 5000
        ]);

        Medicine::create([
            'name' => 'Amoxicillin',
            'type' => 'Kapsul',
            'stock' => 50,
            'price' => 12000
        ]);
    }
}