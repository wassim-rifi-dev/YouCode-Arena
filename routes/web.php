<?php

use App\Http\Controllers\DiscordAuthController;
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
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('characters/choose', 'pages::characters.choose')->name('characters.choose');
    Route::post('logout', [DiscordAuthController::class, 'logout'])->name('logout');
});

require __DIR__.'/settings.php';
