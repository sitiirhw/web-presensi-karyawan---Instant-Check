<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeLoginController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login, langsung lempar ke home
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.employee-login');
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // 2. Auth::attempt otomatis mengecek kecocokan Hash password di database
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            
            // Regenerasi session untuk keamanan
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju sebelumnya atau ke /home
            return redirect()->intended('/home');
        }

        // 3. Jika gagal, kembalikan dengan pesan error
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }
}