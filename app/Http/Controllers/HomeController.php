<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceHistory;

class HomeController extends Controller
{
    public function index()
    {
        // ✅ Ambil 5 data riwayat terbaru dari attendance_histories
        $riwayatLatest = AttendanceHistory::with('employee')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('welcome', compact('riwayatLatest'));
    }
}
