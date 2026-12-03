<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // =====================================
    // MENAMPILKAN HALAMAN PROFIL
    // =====================================
    public function index()
    {
        return view('profile.show', [
            'user' => auth()->user()
        ]);
    }


    // =====================================
    // MEMPERBARUI IDENTITAS DAN KONTAK
    // =====================================
    public function update(Request $request)
    {
        $user = $request->user();

        // Validasi data profil
        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20'
            ],

            'jabatan' => [
                'nullable',
                'string',
                'max:255'
            ],

            'instansi' => [
                'nullable',
                'string',
                'max:255'
            ],

            'alamat' => [
                'nullable',
                'string'
            ],

        ]);

        // Simpan data profil
        // forceFill digunakan agar tidak terhalang
        // pengaturan mass assignment pada model User.
        $user->forceFill($data);
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }


    // =====================================
    // MEMPERBARUI PASSWORD
    // =====================================
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        // Validasi password
        $data = $request->validateWithBag('password', [

            'current_password' => [
                'required',
                'current_password'
            ],

            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],

        ]);

        // Simpan password baru dalam bentuk hash
        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password berhasil diganti.');
    }
}