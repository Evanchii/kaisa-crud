<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


Volt::route('/', 'games.game-list')->name('games.index');

// Game routes
Volt::route('/games', 'games.game-list')->name('games.index');
Volt::route('/games/create', 'games.create-game')->name('games.create');
Volt::route('/games/{game}', 'games.show-game')->name('games.show');
Volt::route('/games/{game}/edit', 'games.update-game')->name('games.edit');

// Profile routes
Route::middleware(['auth', 'verified'])->group(function () {
    Volt::route('/profile/edit', 'profile.update-profile')->name('profile.edit');
});
Volt::route('/profile/{profile}', 'profile.show-profile')->name('profile.show');
// Volt::route('/profile/{profile}', 'profile.show-profile')->name('profile.show');


require __DIR__.'/settings.php';
