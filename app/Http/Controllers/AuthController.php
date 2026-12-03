<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    // =====================================
    // 1. MENAMPILKAN HALAMAN LOGIN
    // =====================================

    public function showLogin()
    {
        return view('auth.login');
    }


    // =====================================
    // 2. MENAMPILKAN HALAMAN REGISTER
    // =====================================

    public function showRegister()
    {
        return view('auth.register');
    }


    // =====================================
    // 3. PROSES REGISTER
    // =====================================

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Membuat username dari email
        $baseUsername = Str::before($request->email, '@');

        $username = $baseUsername;
        $counter = 1;

        // Memastikan username tidak duplikat
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // Membuat akun pengguna
        $user = new User();

        $user->name = $request->name;
        $user->username = $username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->status = 'aktif';
        $user->role = 'user';

        $user->save();

        // Login otomatis setelah register
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di KursusKu.');
    }


    // =====================================
    // 4. PROSES LOGIN
    // =====================================

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email harus diisi.',
            'password.required' => 'Password harus diisi.',
        ]);

        $login = $request->input('login');

        // Memeriksa apakah input berupa email atau username
        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        // Data untuk autentikasi
        $credentials = [
            $field => $login,
            'password' => $request->input('password'),
            'status' => 'aktif',
        ];

        // Proses login
        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            // Memperbarui session
            $request->session()->regenerate();

            $user = Auth::user();

            // ADMIN
            if ($user->role === 'admin') {
                return redirect()
                    ->route('dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Admin KursusKu.');
            }

            // OPERATOR
            if ($user->role === 'operator') {
                return redirect()
                    ->route('dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Operator KursusKu.');
            }

            // PENGGUNA BIASA
            return redirect()
                ->route('profile.index')
                ->with('success', 'Login berhasil! Selamat datang di KursusKu.');
        }

        // Jika login gagal
        return back()
            ->withErrors([
                'login' => 'Username/email atau password salah, atau akun tidak aktif.',
            ])
            ->onlyInput('login');
    }


    // =====================================
    // 5. PROSES LOGOUT
    // =====================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }


    // =====================================
    // 6. HALAMAN LUPA PASSWORD
    // =====================================

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }


    // =====================================
    // 7. MENGIRIM LINK RESET PASSWORD
    // =====================================

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'success',
                'Link reset password berhasil dikirim ke email.'
            );
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }


    // =====================================
    // 8. MENAMPILKAN HALAMAN RESET PASSWORD
    // =====================================

    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }


    // =====================================
    // 9. PROSES RESET PASSWORD
    // =====================================

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'email.required' => 'Email harus diisi.',
            'password.required' => 'Password baru harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),

            function ($user, $password) {

                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password berhasil diubah. Silakan login kembali.'
                );
        }

        return back()->withErrors([
            'email' => [__($status)],
        ]);
    }
}
