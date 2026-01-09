<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class SupervisorDashboardController extends Controller
{
    public function index()
    {
        // ✅ Data Pending (yang perlu divalidasi)
        $pendingAttendances = Attendance::with('employee')
            ->where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // ✅ Data Riwayat (yang sudah divalidasi)
        $historyAttendances = Attendance::with('employee')
            ->whereIn('status', ['Hadir', 'Ditolak'])
            ->orderBy('updated_at', 'desc')
            ->limit(50) // supaya tidak berat
            ->get();

        return view('supervisor.dashboard', compact('pendingAttendances', 'historyAttendances'));
    }
}
