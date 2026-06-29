<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =========================
    // LOGIN
    // =========================

    public function login(Request $request)
    {
        $user = User::where('name', $request->user)->first();

        // USER TIDAK ADA
        if (!$user) {

            return back()->with(
                'error',
                'Akun tidak ditemukan!'
            );

        }

        // PASSWORD SALAH
        if (!Hash::check($request->pass, $user->password)) {

            return back()->with(
                'error',
                'Password salah!'
            );

        }

        // EMAIL BELUM VERIFIKASI
        if (!$user->hasVerifiedEmail()) {

            try {

                $user->sendEmailVerificationNotification();

            } catch (\Exception $e) {

                \Log::error(
                    "Email gagal: " . $e->getMessage()
                );

            }

            return back()->with(
                'error',
                'Email belum diverifikasi! Link baru sudah dikirim.'
            );

        }

        // LOGIN
        Auth::login($user);

        // REGENERATE SESSION
        $request->session()->regenerate();

        // =========================
        // REDIRECT BERDASARKAN ROLE
        // =========================

        // ROLE ADMIN
// ROLE ADMIN
if ($user->role === 'admin') {

    return redirect()
        ->route('admin.dashboard')
        ->with('success', 'Login Admin berhasil!');

}

// ROLE MANAGER
elseif ($user->role === 'manager') {

    return redirect()
        ->route('manager.dashboard')
        ->with('success', 'Login Manager berhasil!');

}

// ROLE CREW
return redirect()
    ->route('crew.dashboard')
    ->with('success', 'Login Crew berhasil!');
    }

    // =========================
    // REGISTER
    // =========================

    public function register_post(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'user'  => 'required',
            'email' => 'required|email|unique:users,email',
            'pass'  => 'required|min:8',
            'role'  => 'required'
        ]);
    
        // 2. Simpan ke Database (GANTI BARIS 101 DENGAN INI)
        $user = User::create([
            'name'     => $request->user,
            'email'    => $request->email,
            'password' => Hash::make($request->pass),
            'role'     => $request->role,
            'status'   => 0, // 0 = belum verifikasi
        ]);
    
        // 3. Setting SSL Mailtrap (Agar tidak error certificate)
        config([
            'mail.mailers.smtp.stream' => [
                'ssl' => [
                    'allow_self_signed' => true,
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ],
        ]);
    
        // 4. Kirim Email
        try {
            $user->sendEmailVerificationNotification();
        } catch (\Exception $e) {
            \Log::error("Mailtrap Error: " . $e->getMessage());
        }
    
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan cek Mailtrap.');
    }
    // =========================
    // LOGOUT
    // =========================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}