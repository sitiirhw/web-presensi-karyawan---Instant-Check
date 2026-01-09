<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_scans', function (Blueprint $table) {
            $table->id();
            // Ganti ke employee_id agar sesuai sistem pabrik
            $table->unsignedBigInteger('employee_id'); 
            $table->longText('face_descriptor'); // Data biometrik wajah
            $table->timestamps();

            // Hubungkan ke tabel employees yang sudah kamu buat
            $table->foreign('employee_id')
                  ->references('id')
                  ->on('employees') 
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_scans');
    }
};