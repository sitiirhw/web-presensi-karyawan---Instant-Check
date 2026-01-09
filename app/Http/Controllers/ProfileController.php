<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\FaceScan; // kalau nama modelmu face_scans
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $employee = $user->employee; // relasi dari User model

        $faceRegistered = false;

        if ($employee) {
            $faceRegistered = FaceScan::where('employee_id', $employee->id)->exists();
        }

        return view('profil', compact('employee', 'faceRegistered'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'name'          => 'required|string',
            'employee_code' => 'required|string|unique:employees,employee_code',
            'department'    => 'required|string',
            'position'      => 'nullable|string',
        ]);

        $employee = Employee::create([
            'name'          => $request->name,
            'employee_code' => $request->employee_code,
            'department'    => $request->department,
            'position'      => $request->position,
        ]);

        $user = Auth::user();
        $user->employee_id = $employee->id;
        $user->save();

        return redirect()->route('profil')->with('success', '✅ Data diri tersimpan, lanjut register wajah!');
    }
}
