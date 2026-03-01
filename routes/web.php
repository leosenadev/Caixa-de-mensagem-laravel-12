<?php
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AcessoController;
use App\Http\Controllers\MensagemController;
use Illuminate\Support\Facades\Route;

Route::resource('/',MensagemController::class);

Route::get('auth/{error?}',[AuthController::class,'index'])->name('auth.index');
Route::post('auth',[AuthController::class,'autenticar'])->name('auth.autenticar');

Route::resource('acesso',AcessoController::class);
Route::resource('app',AppController::class);