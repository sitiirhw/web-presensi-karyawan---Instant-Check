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
        Schema::create('employee_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('subject_id'); 
            $table->timestamps();

            // Foreign key ke tabel karyawan yang sudah ada
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');

            // Foreign key ke tabel area yang baru kita buat di atas
            $table->foreign('subject_id')->references('id')->on('subject_list_models')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_subjects');
    }
};
