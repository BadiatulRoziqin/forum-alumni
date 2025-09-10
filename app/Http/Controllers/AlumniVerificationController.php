<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationResultMail;

class AlumniVerificationController extends Controller
{
    public function index()
    {
        // Show only pending and rejected alumni in verification page
        $alumni = User::with('alumniProfile')
            ->where('role', 'alumni')
            ->whereIn('status', ['pending', 'rejected'])
            ->orderBy('status')
            ->orderBy('created_at', 'desc')
            ->get();

        // Format data for reusable table like alumni-list page
        $alumniData = $alumni->map(function ($user) {
            return [
                'id' => $user->id,
                'avatar' => $user->getAvatarHtml(),
                'name' => $user->name,
                'email' => $user->email,
                'angkatan' => $user->alumniProfile->angkatan ?? '-',
                'no_hp' => $user->alumniProfile->no_hp ?? '-',
                'status_pekerjaan' => ucfirst($user->alumniProfile->status ?? 'belum bekerja'),
                'status' => $user->status,
                'status_badge' => match ($user->status) {
                    'approved' => '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Disetujui</span>',
                    'pending' => '<span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">Pending</span>',
                    'rejected' => '<span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">Ditolak</span>',
                    default => '<span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">Unknown</span>',
                },
                'created_at' => $user->created_at,
                'alumni_profile' => $user->alumniProfile,
            ];
        });

        return view('Dashboard.alumni-verification', compact('alumni', 'alumniData'));
    }

    public function approve(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        
        if ($user->role !== 'alumni' || $user->status !== 'pending') {
            return response()->json(['error' => 'Invalid user status'], 400);
        }

        $user->update(['status' => 'approved']);

        // Send approval email
        try {
            Mail::to($user->email)->send(new VerificationResultMail($user, 'approved'));
        } catch (\Exception $e) {
            \Log::error('Failed to send approval email: ' . $e->getMessage());
        }

        return redirect()->route('alumni-verification.index')->with('success', 'Alumni berhasil disetujui dan email notifikasi telah dikirim.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        // Send rejection email
        Mail::to($user->email)->send(new VerificationCodeMail($user, 'rejected'));

        return redirect()->route('alumni-verification.index')->with('success', 'Alumni berhasil ditolak dan email notifikasi telah dikirim.');
    }

    public function edit($id)
    {
        try {
            $user = User::with('alumniProfile')->findOrFail($id);
            
            if ($user->role !== 'alumni') {
                return response()->json(['success' => false, 'message' => 'User bukan alumni']);
            }

            return response()->json([
                'success' => true,
                'alumni' => $user,
                'profile' => $user->alumniProfile
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Alumni tidak ditemukan']);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'no_hp' => 'required|string|max:20',
                'angkatan' => 'required|string|max:50',
                'status_pekerjaan' => 'required|in:belum bekerja,sudah bekerja',
                'pekerjaan' => 'nullable|string|max:255',
                'status' => 'required|in:pending,approved,rejected'
            ]);

            $user = User::findOrFail($id);
            
            if ($user->role !== 'alumni') {
                return response()->json(['success' => false, 'message' => 'User bukan alumni']);
            }

            // Update user data
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'status' => $request->status
            ]);

            // Update alumni profile
            $user->alumniProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $request->name,
                    'email' => $request->email,
                    'no_hp' => $request->no_hp,
                    'angkatan' => $request->angkatan,
                    'status' => $request->status_pekerjaan,
                    'pekerjaan' => $request->pekerjaan
                ]
            );

            return redirect()->route('alumni-verification.all')->with('success', 'Data alumni berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui data alumni: ' . $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
                'no_hp' => 'required|string|max:20',
                'angkatan' => 'required|string|max:50',
                'status_pekerjaan' => 'required|in:belum bekerja,sudah bekerja',
                'pekerjaan' => 'nullable|string|max:255'
            ]);

            // Create user
            $avatar = 'avatar-' . rand(1, 10) . '.png';
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'alumni',
                'status' => 'approved',
                'avatar' => $avatar,
            ]);

            // Create alumni profile
            AlumniProfile::create([
                'user_id' => $user->id,
                'nama' => $request->name,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'angkatan' => $request->angkatan,
                'status' => $request->status_pekerjaan,
                'pekerjaan' => $request->pekerjaan,
                'foto' => null,
            ]);

            // Send welcome email to newly added alumni
            try {
                Mail::to($user->email)->send(new VerificationResultMail($user, 'approved'));
            } catch (\Exception $e) {
                \Log::error('Failed to send welcome email to new alumni: ' . $e->getMessage());
            }

            return redirect()->route('alumni-verification.all')->with('success', 'Alumni berhasil ditambahkan dan email notifikasi telah dikirim');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menambahkan alumni: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            if ($user->role !== 'alumni') {
                return response()->json(['success' => false, 'message' => 'User bukan alumni']);
            }

            // Delete alumni profile first (foreign key constraint)
            $user->alumniProfile()->delete();
            
            // Delete user
            $user->delete();

            return response()->json(['success' => true, 'message' => 'Alumni berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus alumni: ' . $e->getMessage()]);
        }
    }

    public function getAllAlumni()
    {
        // Show only approved alumni in alumni list page
        $alumni = User::with('alumniProfile')
            ->where('role', 'alumni')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        // Format data for reusable table like peserta page
        $alumniData = $alumni->map(function ($user) {
            return [
                'id' => $user->id,
                'avatar' => $user->getAvatarHtml(),
                'name' => $user->name,
                'email' => $user->email,
                'angkatan' => $user->alumniProfile->angkatan ?? '-',
                'no_hp' => $user->alumniProfile->no_hp ?? '-',
                'status_pekerjaan' => ucfirst($user->alumniProfile->status ?? 'belum bekerja'),
                'status' => $user->status,
                'status_badge' => match ($user->status) {
                    'approved' => '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Disetujui</span>',
                    'pending' => '<span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">Pending</span>',
                    'rejected' => '<span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">Ditolak</span>',
                    default => '<span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">Unknown</span>',
                },
                'created_at' => $user->created_at,
                'alumni_profile' => $user->alumniProfile,
            ];
        });

        return view('Dashboard.alumni-list', compact('alumni', 'alumniData'));
    }
}
