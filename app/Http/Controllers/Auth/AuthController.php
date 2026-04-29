<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Form
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Login Process
    |--------------------------------------------------------------------------
    */

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            $request->session()->regenerate();

            /*
            |--------------------------------------------------------------------------
            | NOTE:
            |--------------------------------------------------------------------------
            | Nanti bisa dikembangkan:
            | - cek role
            | - cek actor/member/employee
            | - login history
            | - multi dashboard
            */

            return redirect()
                ->route('dashboard')
                ->with('success', 'Login berhasil');
        }

        return back()
            ->withInput()
            ->with('error', 'Email atau password salah');
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logout berhasil');
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot Password Form
    |--------------------------------------------------------------------------
    */

    public function forgotPassword()
    {
        return view('auth.forgot_password');
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot Password Process (Dummy)
    |--------------------------------------------------------------------------
    */

    public function forgotPasswordProcess(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email']
        ]);

        /*
        |--------------------------------------------------------------------------
        | Dummy sementara
        |--------------------------------------------------------------------------
        | Nanti:
        | - kirim email reset
        | - token reset password
        */

        return back()->with(
            'success',
            'Link reset password berhasil dikirim (dummy mode)'
        );
    }
}