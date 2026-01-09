<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceHistory;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * ✅ SIMPAN PRESENSI (IN / OUT) → masuk tabel attendances (Pending)
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|in:IN,OUT'
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        // ✅ MODE IN
        if ($request->type === "IN") {

            if (!$attendance) {
                Attendance::create([
                    'employee_id' => $employee->id,
                    'date'        => $today,
                    'check_in'    => now()->toTimeString(),
                    'status'      => 'Pending',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => '✅ Check-in berhasil, menunggu validasi supervisor'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => '⚠️ Kamu sudah check-in hari ini'
            ], 400);
        }

        // ✅ MODE OUT
        if ($request->type === "OUT") {

            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Belum check-in, tidak bisa check-out'
                ], 400);
            }

            if ($attendance->check_out) {
                return response()->json([
                    'success' => false,
                    'message' => '⚠️ Kamu sudah check-out hari ini'
                ], 400);
            }

            $attendance->update([
                'check_out' => now()->toTimeString(),
                'status'    => 'Pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => '✅ Check-out berhasil, menunggu validasi supervisor'
            ]);
        }
    }


    /**
     * ✅ VALIDASI PRESENSI (SUPERVISOR)
     */
    public function validateAttendance(Request $request)
    {
        if (auth()->user()->role !== 'supervisor') {
            return back()->with('error', 'Hanya supervisor yang boleh validasi.');
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'action'        => 'required|in:approve,reject'
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        // ✅ APPROVE
        if ($request->action === 'approve') {

            AttendanceHistory::create([
                'employee_id' => $attendance->employee_id,
                'date'        => $attendance->date,
                'time_in'     => $attendance->check_in,
                'time_out'    => $attendance->check_out,
                'status'      => 'Hadir',
                'remarks'     => 'Disetujui supervisor: ' . auth()->user()->name
            ]);

            $attendance->delete();
            return back()->with('success', '✅ Presensi disetujui dan masuk ke riwayat');
        }

        // ✅ REJECT
        AttendanceHistory::create([
            'employee_id' => $attendance->employee_id,
            'date'        => $attendance->date,
            'time_in'     => $attendance->check_in,
            'time_out'    => $attendance->check_out,
            'status'      => 'Ditolak',
            'remarks'     => 'Ditolak supervisor: ' . auth()->user()->name
        ]);

        $attendance->delete();
        return back()->with('info', '❌ Presensi ditolak dan masuk ke riwayat');
    }


    /**
     * ✅ HISTORY / RIWAYAT PRESENSI EMPLOYEE
     */
    public function history()
    {
        $user = Auth::user();

        if (!$user->employee_id) {
            return back()->with('error', 'Kamu belum mengisi data diri!');
        }

        $employeeId = $user->employee_id;

        $pending = Attendance::where('employee_id', $employeeId)
            ->orderBy('date', 'desc')
            ->get();

        $histories = AttendanceHistory::where('employee_id', $employeeId)
            ->orderBy('date', 'desc')
            ->get();

        return view('history', compact('pending', 'histories'));
    }

    /**
     * ✅ DELETE PRESENSI (SUPERVISOR)
     */
    public function delete($id)
    {
        Attendance::findOrFail($id)->delete();
        return back()->with('success', '✅ Presensi berhasil dihapus');
    }
}
