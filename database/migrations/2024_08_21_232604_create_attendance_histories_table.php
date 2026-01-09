<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_histories', function (Blueprint $table) {
            $table->id();
            // Ganti student_id menjadi employee_id
            $table->unsignedBigInteger('employee_id'); 
            $table->date('date');
            $table->string('status'); // Hadir, Sakit, Izin
            $table->text('remarks')->nullable(); // Alasan jika izin
            $table->timestamps();

            // Hubungkan ke tabel employees yang baru
            $table->foreign('employee_id')
                  ->references('id')
                  ->on('employees') 
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_histories');
    }
};

