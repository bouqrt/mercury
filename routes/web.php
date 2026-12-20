<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('/demo', function () {
    abort_unless(config('mercury.demo'), 404);
    auth()->login(User::where('email', 'crm@example.invalid')->firstOrFail());
    request()->session()->regenerate();

    return redirect()->route('dashboard');
})->middleware('throttle:15,1')->name('demo');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('contacts.index'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('contacts', ContactController::class);
    Route::resource('groups', GroupController::class)->except('show');
    Route::post('/contacts/{contact}/notes', [ContactController::class, 'note'])->name('notes.store');
    Route::post('/contacts/{contact}/favorite', [ContactController::class, 'favorite'])->name('contacts.favorite');
    Route::get('/export', [ContactController::class, 'export'])->name('export');
    Route::post('/import', [ContactController::class, 'import'])->middleware('throttle:5,1')->name('import');
});
require __DIR__.'/auth.php';
