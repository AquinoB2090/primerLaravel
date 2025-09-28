<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GamesController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/games', [GamesController::class, 'index'])->name ('games');


Route::get('/games/create', [GamesController::class, 'create'])->name('gamesCreate');


Route::get('/games/{name_game}/{categoria?}',  [GamesController::class, 'help']);

Route::post('/games/storeVideogames', [GamesController::class, 'storeVideogame'])->name('createVideogame');

Route::get('/view/{game_id}', [GamesController::class, 'view'])->name('viewGame');

Route::post('/games/updateVideogames', [GamesController::class, 'updateVideogame'])->name('updateVideogame');

Route::get('/delete/{game_id}', [GamesController::class, 'delete'])->name('deleteGame');

Route::resource('categories',CategoryController::class);
