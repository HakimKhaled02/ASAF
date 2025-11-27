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
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function () {
    // Simple admin login - you can enhance this later with proper authentication
    $email = request('email');
    $password = request('password');
    
    // For now, just redirect to a placeholder admin dashboard
    // You can add proper authentication logic here later
    if ($email && $password) {
        // TODO: Add proper authentication logic
        return redirect('/admin/dashboard')->with('success', 'Login successful');
    }
    
    return back()->with('error', 'Invalid credentials');
})->name('admin.login.submit');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::post('/admin/logout', function () {
    // TODO: Add proper logout logic when authentication is implemented
    return redirect('/admin')->with('success', 'Logged out successfully');
})->name('admin.logout');

// Admin Programs Management
Route::get('/admin/programs', [AdminProgramController::class, 'index'])->name('admin.programs.index');
Route::get('/admin/programs/create', [AdminProgramController::class, 'create'])->name('admin.programs.create');
Route::post('/admin/programs', [AdminProgramController::class, 'store'])->name('admin.programs.store');
Route::delete('/admin/programs/{slug}', [AdminProgramController::class, 'destroy'])->name('admin.programs.destroy');

