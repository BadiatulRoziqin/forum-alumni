<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumAlumniController;
use App\Http\Controllers\AlumniRegisterController;
use App\Http\Controllers\AlumniVerificationController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\SettingsController;

// Simple landing page redirect to login
Route::get('/', function () {
    return redirect()->route('login.index');
})->name('index');

Route::middleware(['web', 'guest'])->group(function () {
    // Alumni Registration Routes
    Route::controller(AlumniRegisterController::class)->prefix('alumni')->name('alumni.')->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register')->name('register.store');
        Route::get('/register/success', 'registrationSuccess')->name('register.success');
    });

    // Login Routes
    Route::controller(AuthenticationController::class)->prefix('login')->name('login.')->group(function () {
        Route::get('/', function () {
            return view('auth.login');
        })->name('index');

        Route::post('/', [AuthenticationController::class, 'store'])->name('store');
    });
});

Route::middleware(['auth', 'check.approved'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Alumni Forum
    Route::controller(ForumAlumniController::class)->prefix('forum-alumni')->name('forum-alumni.')->middleware(['check.alumni.approved'])->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/post/{postId}', 'getPost')->name('post.get');
        Route::get('/post/{postId}/comments', 'getComments')->name('post.comments');
        Route::post('/{postId}/like', 'toggleLike')->name('like');
        Route::post('/{postId}/comment', 'addComment')->name('comment');
        Route::post('/comment/{commentId}/like', 'toggleCommentLike')->name('comment.like');
        Route::delete('/post/{postId}', 'destroy')->name('post.delete');
        Route::delete('/comment/{commentId}', 'deleteComment')->name('comment.delete');
    });

    // Admin Only Routes
    Route::middleware(['deny.roles:siswa'])->group(function () {
        // Alumni Verification Routes (Admin Only)
        Route::controller(AlumniVerificationController::class)->prefix('alumni-verification')->name('alumni-verification.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/all', 'getAllAlumni')->name('all');
            Route::post('/{userId}/approve', 'approve')->name('approve');
            Route::post('/{userId}/reject', 'reject')->name('reject');
        });

        // Alumni CRUD Routes (Admin Only)
        Route::controller(AlumniVerificationController::class)->prefix('alumni')->name('alumni.')->group(function () {
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // Settings Routes
        Route::controller(SettingsController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/profile', 'updateProfile')->name('profile');
            Route::post('/alumni-profile', 'updateAlumniProfile')->name('alumni-profile');
            Route::post('/password', 'updatePassword')->name('password');
        });
    });

    // Logout
    Route::get('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});
