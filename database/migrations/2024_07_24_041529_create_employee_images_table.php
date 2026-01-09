<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_images', function (Blueprint $table) {
            $table->id();
            // Kolom ini harus menyambung ke tabel karyawan
            $table->unsignedBigInteger('employee_id'); 
            $table->string('image_path');
            $table->timestamps();

            // BAGIAN YANG ERROR TADI:
            // Pastikan 'references' mengarah ke 'id' di tabel 'employees'
            $table->foreign('employee_id')
                  ->references('id')
                  ->on('employees') 
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_images');
    }
};