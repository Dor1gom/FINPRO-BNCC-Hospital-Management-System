<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            //menghubungkan langsung dengan janji temu terkait untuk memudahkan akses data pasien dan dokter
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->text('diagnosis');
            $table->text('treatment_plan');
            $table->text('perescriptions')->nullable(); //resep obat yang dibuat jika ada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
