<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::redirect('/login', '/connexion');
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $nombreDepartements = Department::count();
        $nombreEmployes = Employee::count();
        $masseSalariale = Employee::sum('salaire');
        $derniersEmployes = Employee::with('department')->latest()->limit(5)->get();

        return view('dashboard', compact(
            'nombreDepartements',
            'nombreEmployes',
            'masseSalariale',
            'derniersEmployes',
        ));
    })->name('dashboard');

    Route::resource('departments', DepartmentController::class);
    Route::resource('employees', EmployeeController::class);
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
});
