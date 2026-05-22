<?php

use App\Http\Controllers\auth\AuthController;
use App\Livewire\Admin\Attendance;
use App\Models\Attendance as ModelsAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'admin') {
        return redirect('/admin');
    }

    return view('user.dashboard');
});

Route::get('/',[AuthController::class, 'login'])->name('login');
Route::post('/action/login',[AuthController::class, 'actionLogin'])->name('action.login');
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');

// Routing admin
Route::middleware(['role:admin'])->group(function(){
Route::get('/admin', function () {
    return view('admin.index');
});
Route::get('/position', function () {
    return view('admin.position');
}); 
Route::get('/employee', function () {
    return view('admin.pegawai');
}); 
Route::get('/user',function(){
    return view('admin.pengguna');
});
Route::get('/payroll',function(){
    return view('admin.payroll');
});
Route::get('/admin/attendance',function(){
    return view('admin.kehadiran');
});


});

// END ROUTING ADMIN
Route::middleware(['role:user'])->group(function(){
Route::get('/attendance', function(){
    return view('user.kehadiran');
});
});
Route::middleware(['auth'])->group(function() {
    Route::get('/profile', function() {
        if (Auth::user()->role === 'admin') {
            return view('admin.profile');
        }
        return view('user.profile');
    })->name('profile');
});

// Serving storage files fallback (very useful for local development on Windows without symlinks)
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');
