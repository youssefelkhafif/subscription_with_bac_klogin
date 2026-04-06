<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//=======================================================

Route::get("/home", [HomeController::class, "indexParticipant"])
    ->name("participant")
    ->middleware("auth");

Route::middleware(["auth", "creator"])->group(function () {
    Route::get("/creator", [HomeController::class, "indexcreator"])->name("creator"); 
    Route::post("/creator/post", [HomeController::class, "store"])->name("creator.store");
});


Route::middleware('auth')->group(function () {
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription');
    Route::post('/subscription', [SubscriptionController::class, 'store'])->name('subscription.store');
});

//=======================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
