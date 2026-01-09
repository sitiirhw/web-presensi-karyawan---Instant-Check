<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaceScan extends Model
{
    use HasFactory;

    protected $table = 'face_scans';

    protected $fillable = [
        'employee_id',
        'face_descriptor', // ✅ sesuai kolom database kamu
    ];

    // ✅ biar otomatis json decode jadi array kalau dipanggil
    protected $casts = [
        'face_descriptor' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
