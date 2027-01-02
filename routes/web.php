<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ChooseCharacterController;
use App\Http\Controllers\DiscordAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::get('locale/{locale}', function (Request $request, string $locale) {
    $request->session()->put('locale', $locale);
    $request->user()?->forceFill(['locale' => $locale])->save();

    return back();
})->whereIn('locale', SetLocale::SUPPORTED)->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::view('login', 'pages::auth.login')->name('login');
    Route::get('auth/discord/redirect', [DiscordAuthController::class, 'redirect'])->name('auth.discord.redirect');
    Route::get('auth/discord/callback', [DiscordAuthController::class, 'callback'])->name('auth.discord.callback');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', HomeController::class)->name('dashboard');
    Route::get('characters/choose', [ChooseCharacterController::class, 'show'])->name('characters.choose');
    Route::post('characters/{character}/choose', [ChooseCharacterController::class, 'store'])->name('characters.store');
    Route::post('logout', [DiscordAuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('users', [AdminUserController::class, 'index'])->name('users');
    Route::get('questions', [AdminQuestionController::class, 'index'])->name('questions');
    Route::post('questions', [AdminQuestionController::class, 'store'])->name('questions.store');
    Route::put('questions/{question}', [AdminQuestionController::class, 'update'])->name('questions.update');
    Route::delete('questions/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');
});

require __DIR__.'/settings.php';
