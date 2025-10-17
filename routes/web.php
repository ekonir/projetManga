<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MangaController;

Route::get('/', function () {return view('welcome');});
Route::get('/listerMangas', [MangaController::class, 'listMangas'])->name('listManga');
Route::get('/ajouterManga', [MangaController::class, 'addManga'])->name('addManga');
Route::post('/validerManga', [MangaController::class, 'validManga'])->name('validManga');
