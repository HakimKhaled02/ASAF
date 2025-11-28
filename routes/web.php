<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\AdminProgramController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/programs/{slug}', [ProgramController::class, 'show'])->name('programs.show');

Route::get('/admin', function () {
    // Redirect to dashboard if already logged in
    if (session('admin_logged_in')) {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.login');
})->name('admin.login');

Route::get('/admin/forgot-password', function () {
    return view('admin.forgot-password');
})->name('admin.forgot-password');

Route::post('/admin/forgot-password', function () {
    $email = request('email');
    $adminEmail = config('admin.email');
    
    if ($email === $adminEmail) {
        return redirect()->route('admin.forgot-password')->with('success', 'Password reset successful. Please use the credentials below to login.');
    }
    
    return back()->with('error', 'Email address not found. Please enter the correct admin email address.')->withInput();
})->name('admin.forgot-password.submit');

Route::post('/admin/login', function () {
    $email = request('email');
    $password = request('password');
    
    $adminEmail = config('admin.email');
    $adminPassword = config('admin.password');
    
    if ($email === $adminEmail && $password === $adminPassword) {
        session(['admin_logged_in' => true]);
        return redirect('/admin/dashboard')->with('success', 'Login successful');
    }
    
    return back()->with('error', 'Invalid email or password')->withInput();
})->name('admin.login.submit');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('admin.auth');

Route::post('/admin/logout', function () {
    session()->forget('admin_logged_in');
    return redirect('/admin')->with('success', 'Logged out successfully');
})->name('admin.logout');

// Admin Programs Management
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/programs', [AdminProgramController::class, 'index'])->name('admin.programs.index');
    Route::get('/admin/programs/create', [AdminProgramController::class, 'create'])->name('admin.programs.create');
    Route::post('/admin/programs', [AdminProgramController::class, 'store'])->name('admin.programs.store');
    Route::delete('/admin/programs/{slug}', [AdminProgramController::class, 'destroy'])->name('admin.programs.destroy');
});

