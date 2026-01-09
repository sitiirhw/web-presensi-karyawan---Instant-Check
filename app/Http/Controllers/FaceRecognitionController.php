<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FaceScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FaceRecognitionController extends Controller
{
    public function index()
    {
        return view('face_recognition');
    }

    public function showFaceRecognition()
    {
        return view('face_recognition');
    }

    public function showRegister()
    {
        return view('face_register');
    }

    /*
    |-------------------------------------------------------------
    | ✅ REGISTER SAVE
    |-------------------------------------------------------------
    */
    public function registerSave(Request $request)
    {
        try {
            Log::info('=== REGISTER FACE REQUEST ===');
            Log::info('Request data:', $request->all());

            $validated = $request->validate([
                'employee_id'      => 'required|exists:employees,id',
                'face_descriptor'  => 'required|array|size:128'
            ]);

            Log::info('Register validation passed');
            Log::info('Descriptor length: ' . count($request->face_descriptor));

            $jsonDescriptor = json_encode($request->face_descriptor);

            if ($jsonDescriptor === false) {
                Log::error('JSON encoding failed on register!');
                return response()->json([
                    'success' => false,
                    'message' => '❌ Gagal encode JSON (register)'
                ], 500);
            }

            FaceScan::updateOrCreate(
                ['employee_id' => $request->employee_id],
                ['face_descriptor' => $jsonDescriptor]
            );

            Log::info('✅ Register face saved successfully');

            return response()->json([
                'success' => true,
                'message' => '✅ Wajah berhasil diregistrasi'
            ]);

        } catch (\Exception $e) {
            Log::error('Error in registerSave:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => '❌ Error Register: ' . $e->getMessage()
            ], 500);
        }
    }

    /*
    |-------------------------------------------------------------
    | ✅ SIMPAN FACE SCAN
    |-------------------------------------------------------------
    */
    public function saveScan(Request $request)
    {
        try {
            Log::info("BODY RAW", ['raw' => $request->getContent()]);
            Log::info("ALL REQUEST", $request->all());

            Log::info('=== FACE SCAN REQUEST ===');
            Log::info('Request data:', $request->all());

            $validated = $request->validate([
                'employee_id'      => 'required|exists:employees,id',
                'face_descriptor'  => 'required|array|size:128'
            ]);

            Log::info('Validation passed');
            Log::info('Descriptor length: ' . count($request->face_descriptor));
            Log::info('Descriptor preview:', array_slice($request->face_descriptor, 0, 5));

            $jsonDescriptor = json_encode($request->face_descriptor);

            if ($jsonDescriptor === false) {
                Log::error('JSON encoding failed!');
                return response()->json([
                    'success' => false,
                    'message' => '❌ Gagal encode JSON'
                ], 500);
            }

            FaceScan::updateOrCreate(
                ['employee_id' => $request->employee_id],
                ['face_descriptor' => $jsonDescriptor]
            );

            Log::info('✅ Face scan saved successfully');

            return response()->json([
                'success' => true,
                'message' => '✅ Wajah berhasil disimpan ke database'
            ]);

        } catch (\Exception $e) {
            Log::error('Error in saveScan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => '❌ Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /*
    |-------------------------------------------------------------
    | ✅ Fetch labels
    |-------------------------------------------------------------
    */
    public function fetchLabels()
    {
        $labels = FaceScan::pluck('employee_id');
        return response()->json($labels);
    }

    /*
    |-------------------------------------------------------------
    | ✅ Fetch descriptors
    |-------------------------------------------------------------
    */
    public function fetchDescriptors()
    {
        $faces = FaceScan::all()->map(function ($face) {
            $descriptor = json_decode($face->face_descriptor);

            if (!is_array($descriptor) || count($descriptor) !== 128) {
                return null;
            }

            return [
                'employee_id' => $face->employee_id,
                'descriptor'  => $descriptor
            ];
        })->filter()->values();

        return response()->json($faces);
    }

    /*
    |-------------------------------------------------------------
    | ✅ Ambil info employee
    |-------------------------------------------------------------
    */
    public function getEmployeeInfo($label)
    {
        $employee = Employee::find($label);

        if (!$employee) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'name'       => $employee->name,
            'id_number'  => $employee->employee_code,
            'department' => $employee->department,
            'position'   => $employee->position,
        ]);
    }
}
