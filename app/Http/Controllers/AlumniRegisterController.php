<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class AlumniRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.alumni-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'no_hp' => 'required|string|max:20',
            'angkatan' => 'required|string|max:50',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
        ]);

        // Create user account with pending status and default avatar
        $avatar = 'avatar-' . rand(1, 10) . '.png';
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'alumni',
            'status' => 'pending',
            'avatar' => $avatar, // Random default avatar like tambah peserta
        ]);

        // Create basic alumni profile (other fields can be filled later in dashboard)
        AlumniProfile::create([
            'user_id' => $user->id,
            'nama' => $request->name, // Use the same name as account
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'angkatan' => $request->angkatan,
            'status' => 'belum bekerja', // Default status
            'pekerjaan' => null,
            'foto' => null,
        ]);

        return redirect()->route('alumni.register.success')
            ->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi admin.');
    }

    public function registrationSuccess()
    {
        return view('auth.alumni-register-success');
    }
}
