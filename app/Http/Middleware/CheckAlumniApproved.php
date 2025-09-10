<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAlumniApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Allow admin and other roles to access forum
            if ($user->role !== 'alumni') {
                return $next($request);
            }
            
            // For alumni, check if they are approved
            if ($user->role === 'alumni' && $user->status !== 'approved') {
                $message = match($user->status) {
                    'pending' => 'Akun Anda sedang menunggu verifikasi admin. Silakan tunggu email konfirmasi untuk mengakses forum alumni.',
                    'rejected' => 'Akun Anda telah ditolak. Silakan hubungi admin untuk informasi lebih lanjut.',
                    default => 'Status akun Anda tidak valid. Silakan hubungi admin.'
                };
                
                return redirect()->route('dashboard')->with('error', $message);
            }
        }
        
        return $next($request);
    }
}
