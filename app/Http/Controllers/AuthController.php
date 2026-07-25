<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{

    public function login(){
        return view('welcome');
    }
    /**
     * Proses Login
     */
    public function loginProcess(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $remember = $request->has('remember');

        if (!Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ], $remember)) {

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau Password salah.');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {

            return redirect('/employee');
        }

        /**
         * Akun belum aktif
         */
        if (strtolower($user->status) != 'active') {

            Auth::logout();

            return redirect()->route('waiting.verification');
        }

        /**
         * Admin
         */
        if (strtolower($user->role) == 'admin') {

            return redirect('/hrd/dashboard');
        }

        /**
         * Employee belum melengkapi data
         */
        

        /**
         * Employee Dashboard
         */
        return redirect()->route('dashboard_absensi');
    }

    /**
     * Halaman Register
     */
     
    public function register()
    {
        return view('register');
    }

    /**
     * Proses Register
     */
    public function registerProcess(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'password_confirmation' => ['required'],
        ]);

        if ($request->password !== $request->password_confirmation) {
            return back()
                ->withInput()
                ->withErrors([
                    'password_confirmation' => 'Konfirmasi password tidak sama dengan password.'
                ]);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status' => 'waiting',
        ]);

        return redirect('/');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

}
