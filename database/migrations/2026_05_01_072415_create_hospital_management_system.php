<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Dokter (Doctors)
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialist');
            $table->string('phone', 20);
            $table->string('email')->unique();
            $table->timestamps();
        });

        // 2. Tabel Pasien (Patients)
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nik', 16)->unique();
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->text('address');
            $table->string('phone', 20);
            $table->timestamps();
        });

        // 3. Tabel Obat (Medicines)
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // Sirup, Tablet, Kapsul
            $table->integer('stock');
            $table->decimal('price', 15, 2);
            $table->timestamps();
        });

        // 4. Tabel Janji Temu (Appointments)
        // Menghubungkan Pasien ke Dokter untuk konsultasi
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->dateTime('appointment_date');
            $table->text('complaint'); // Keluhan awal
            $table->enum('status', ['pending', 'process', 'done', 'cancelled'])->default('pending');
            $table->timestamps();
        });

        // 5. Tabel Rekam Medis (Medical Records)
        // Dibuat setelah dokter memeriksa pasien dari janji temu
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->date('check_up_date');
            $table->text('diagnosis');
            $table->text('treatment');
            $table->timestamps();
        });

        // 6. Tabel Pivot: Resep Obat (Prescriptions)
        // Menghubungkan Rekam Medis dengan banyak Obat
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medical_record_id')->constrained()->onDelete('cascade');
            $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
            $table->string('dosage'); // Contoh: 3x1 sehari
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('doctors');
    }
};