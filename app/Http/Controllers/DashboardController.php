<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ForumPost;
use App\Models\ForumComment;
use App\Models\ForumLike;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller {
    public function index()
    {
        $user = Auth::user();
        
        $data = ['user' => $user];
        
        if ($user->role === 'admin') {
            // Admin dashboard - forum statistics
            $data['cardData'] = $this->getAlumniCardData($user);
            $data['chartData'] = $this->getAlumniChartData($user);
        } elseif ($user->role === 'alumni') {
            // Alumni dashboard data
            $data['cardData'] = $this->getAlumniCardData($user);
            $data['chartData'] = $this->getAlumniChartData($user);
        } else {
            // Siswa dashboard - simplified
            $data['cardData'] = $this->getSiswaCardData($user);
            $data['chartData'] = $this->getSiswaChartData($user);
        }
        
        return view('Dashboard.Dashboard', $data);
    }


    private function getSiswaCardData($user) {
        // Simple card data for siswa users
        return [
            'total_posts' => ForumPost::where('user_id', $user->id)->count(),
            'total_comments' => ForumComment::where('user_id', $user->id)->count(),
            'total_likes' => ForumLike::where('user_id', $user->id)->count(),
            'show_kelas_card' => false
        ];
    }



    private function getSiswaChartData($user)
    {
        // Simple chart data for siswa - forum activity per month
        $currentYear = now()->year;
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $currentMonth = now()->month;

        $monthlyPosts = [];
        for ($month = 1; $month <= 12; $month++) {
            if ($month <= $currentMonth) {
                $count = ForumPost::where('user_id', $user->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $currentYear)
                    ->count();
                $monthlyPosts[] = $count;
            } else {
                $monthlyPosts[] = 0;
            }
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Postingan Saya',
                    'data' => $monthlyPosts,
                    'backgroundColor' => '#3B82F6',
                    'type' => 'bar'
                ]
            ]
        ];
    }

    private function getAlumniCardData($user)
    {
        // Get alumni-specific statistics
        $totalAlumni = User::where('role', 'alumni')->where('status', 'approved')->count();
        $totalPosts = ForumPost::where('user_id', $user->id)->count();
        $totalComments = ForumComment::where('user_id', $user->id)->count();
        $totalLikes = ForumLike::where('user_id', $user->id)->count();

        return [
            'total_alumni' => $totalAlumni,
            'total_posts' => $totalPosts,
            'total_comments' => $totalComments,
            'total_likes' => $totalLikes,
            'show_kelas_card' => false
        ];
    }

    private function getAlumniChartData($user)
    {
        // Simple chart data for alumni - posts per month
        $currentYear = now()->year;
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $currentMonth = now()->month;

        $monthlyPosts = [];
        for ($month = 1; $month <= 12; $month++) {
            if ($month <= $currentMonth) {
                $count = ForumPost::where('user_id', $user->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $currentYear)
                    ->count();
                $monthlyPosts[] = $count;
            } else {
                $monthlyPosts[] = 0;
            }
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Postingan Saya',
                    'data' => $monthlyPosts,
                    'backgroundColor' => '#8B5CF6',
                    'type' => 'bar'
                ]
            ]
        ];
    }
}