<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\UserAttemptController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\EmployeeLoginController;
use App\Http\Controllers\SupervisorDashboardController;

/*
|-------------------------------------------------------------------------- 
| GUEST ROUTES (BELUM LOGIN)
|-------------------------------------------------------------------------- 
*/
Route::middleware('guest')->group(function () {

    Route::get('/', [EmployeeLoginController::class, 'showLogin'])->name('login.employee');
    Route::get('/login', [EmployeeLoginController::class, 'showLogin'])->name('login');

    Route::post('/login', [EmployeeLoginController::class, 'login'])->name('login.action');
});

/*
|-------------------------------------------------------------------------- 
| AUTH ROUTES (SUDAH LOGIN)
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->group(function () {

    // redirect sesuai role
    Route::get('/home', function () {
        if (auth()->user()->role === 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        }
        return redirect()->route('welcome');
    })->name('home');

    // karyawan dashboard
    Route::get('/welcome', [HomeController::class, 'index'])->name('welcome');

    /*
    |----------------------------------------------------------------------
    | ✅ RIWAYAT PRESENSI FULL PAGE (UNTUK BUTTON "LIHAT SEMUA RIWAYAT")
    |----------------------------------------------------------------------
    */
    Route::get('/riwayat', [AttendanceController::class, 'history'])->name('attendance.history');


    /*
    |----------------------------------------------------------------------
    | ✅ SUPERVISOR DASHBOARD
    |----------------------------------------------------------------------
    */
    Route::get('/dashboard/supervisor', [SupervisorDashboardController::class, 'index'])
        ->name('supervisor.dashboard');

    // logout
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login.employee');
    })->name('logout');


    /*
    |----------------------------------------------------------------------
    | ✅ PROFILE
    |----------------------------------------------------------------------
    */
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');
    Route::post('/profil/save', [ProfileController::class, 'save'])->name('profil.save');


    /*
    |----------------------------------------------------------------------
    | ✅ FACE RECOGNITION + REGISTER
    |----------------------------------------------------------------------
    */
    Route::prefix('face')->name('face.')->group(function () {

        // halaman recognition
        Route::get('/recognition', [FaceRecognitionController::class, 'showFaceRecognition'])->name('recognition');

        // register wajah
        Route::get('/register', [FaceRecognitionController::class, 'showRegister'])->name('register');
        Route::post('/register/save', [FaceRecognitionController::class, 'registerSave'])->name('register.save');

        // fetch labels & descriptors
        Route::get('/fetch-labels', [FaceRecognitionController::class, 'fetchLabels'])->name('labels');
        Route::get('/fetch-descriptors', [FaceRecognitionController::class, 'fetchDescriptors'])->name('descriptors');

        // simpan scan wajah
        Route::post('/save-scan', [FaceRecognitionController::class, 'saveScan'])->name('save');

        // info employee
        Route::get('/employee-info/{label}', [FaceRecognitionController::class, 'getEmployeeInfo'])->name('employee.info');
    });


    /*
    |----------------------------------------------------------------------
    | ✅ ATTENDANCE
    |----------------------------------------------------------------------
    */
    Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');

    // validasi supervisor (approve/reject)
    Route::post('/attendance/validate', [AttendanceController::class, 'validateAttendance'])->name('attendance.validate');

    Route::delete('/attendance/{id}', [AttendanceController::class, 'delete'])
    ->name('attendance.delete');


    /*
    |----------------------------------------------------------------------
    | ✅ SYSTEM ATTEMPT
    |----------------------------------------------------------------------
    */
    Route::post('/user-attempt', [UserAttemptController::class, 'handleAttempt'])->name('user.attempt');
});


/*
|-------------------------------------------------------------------------- 
| TEST ROUTES (DI LUAR AUTH - TIDAK DIUBAH)
|-------------------------------------------------------------------------- 
*/
Route::get('/face/test', function () {
    return view('face_recognition_TEST');
})->name('face.test');

Route::get('/diagnostic', function () {
    return view('diagnostic_test');
});

Route::get('/face/vanilla', function () {
    return view('face_recognition_VANILLA');
})->name('face.vanilla');

Route::get('/face/strict', function () {
    return view('face_recognition_STRICT');
})->name('face.strict');

