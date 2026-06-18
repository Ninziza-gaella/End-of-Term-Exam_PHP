<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/vehicles/{id}/edit', [DashboardController::class, 'editVehicle'])->name('vehicles.edit');
    Route::put('/vehicles/{id}', [DashboardController::class, 'updateVehicle'])->name('vehicles.update');
    Route::delete('/vehicles/{id}', [DashboardController::class, 'deleteVehicle'])->name('vehicles.delete');
    // Client 
    Route::get('/clients/{id}/edit', [DashboardController::class, 'editClient'])->name('clients.edit');
    Route::put('/clients/{id}', [DashboardController::class, 'updateClient'])->name('clients.update');
    Route::delete('/clients/{id}', [DashboardController::class, 'deleteClient'])->name('clients.delete');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 
    Route::post('/clients', [DashboardController::class, 'storeClient'])->name('clients.store');
    Route::post('/vehicles', [DashboardController::class, 'storeVehicle'])->name('vehicles.store');
    Route::post('/vehicles/link', [DashboardController::class, 'linkVehicle'])->name('vehicles.link');
});
