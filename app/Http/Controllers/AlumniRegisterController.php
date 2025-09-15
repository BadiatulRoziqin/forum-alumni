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
        \Log::info('Alumni registration attempt', ['email' => $request->email]);
        
        try {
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
            
            \Log::info('Validation passed for alumni registration');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed for alumni registration', ['errors' => $e->errors()]);
            throw $e;
        }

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
        try {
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
            
            \Log::info('Alumni profile created successfully', ['user_id' => $user->id]);
        } catch (\Exception $e) {
            \Log::error('Failed to create alumni profile', ['error' => $e->getMessage(), 'user_id' => $user->id]);
            // Delete the user if profile creation fails
            $user->delete();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat membuat profil alumni.'])->withInput();
        }

        \Log::info('Redirecting to success page');
        return redirect()->route('alumni.register.success')
            ->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi admin.');
    }

    public function registrationSuccess()
    {
        return view('auth.alumni-register-success');
    }
}
