<?php

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TimerSessionController;
use App\Http\Controllers\DiaryEntryController;
use App\Http\Controllers\DiaryImageController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitLogController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PetAccessoryController;

use Illuminate\Support\Facades\Route;

Route::resource('usuarios', UsuarioController::class);
Route::resource('subscriptions', SubscriptionController::class);
Route::resource('timer-sessions', TimerSessionController::class);
Route::resource('diary-entries', DiaryEntryController::class);
Route::resource('diary-images', DiaryImageController::class);
Route::resource('habits', HabitController::class);
Route::resource('habit-logs', HabitLogController::class);
Route::resource('pets', PetController::class);
Route::resource('pet-accessories', PetAccessoryController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/principal', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('principal');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
