<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('alumniProfile');
        return view('Dashboard.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('images/avatar'), $avatarName);
            $user->avatar = $avatarName;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini tidak benar']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah');
    }

    public function updateAlumniProfile(Request $request)
    {
        $user = Auth::user();
        
        // Only allow alumni to update their profile
        if ($user->role !== 'alumni') {
            return redirect()->back()->withErrors(['error' => 'Akses ditolak']);
        }

        $request->validate([
            'no_hp' => 'required|string|max:20',
            'status_pekerjaan' => 'required|in:belum bekerja,sudah bekerja',
            'pekerjaan' => 'nullable|string|max:255|required_if:status_pekerjaan,sudah bekerja'
        ]);

        // Update alumni profile
        $user->alumniProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'no_hp' => $request->no_hp,
                'status' => $request->status_pekerjaan,
                'pekerjaan' => $request->status_pekerjaan === 'sudah bekerja' ? $request->pekerjaan : null
            ]
        );

        return redirect()->back()->with('success', 'Informasi alumni berhasil diperbarui');
    }
}
