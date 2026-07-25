<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;

class GoogleAuthController extends Controller
{
    /**
     * Redirect ke Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback dari Google
     */
    public function handleGoogleCallback()
    {
        try {

            $googleUser = Socialite::driver('google')->stateless()->user();

            // Cari user berdasarkan email
            $user = User::where('email', $googleUser->email)->first();

            // Jika belum ada, registrasi otomatis
            if (!$user) {

                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'role'      => 'user',
                    'password'  => Hash::make(Str::random(24)),
                    'status' => 'inactive',
                ]);
            } else {

                // Jika akun sudah ada tapi belum punya google_id
                if (empty($user->google_id)) {
                    $user->update([
                        'google_id' => $googleUser->id
                    ]);
                }
            }

            $employee = Employee::where('user_id', $user->id)->first();

            Auth::login($user);



            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect('/hrd/dashboard');
            }

            if (!$employee) {
                return redirect('/employee');
            }

            if ($user->status !== 'active') {
                return redirect()->route('waiting.verification');
            }

            return redirect()->route('dashboard_absensi');
        } catch (Exception $e) {

            return redirect('/')
                ->with('error', 'Login Google gagal: ' . $e->getMessage());
        }
    }
}
