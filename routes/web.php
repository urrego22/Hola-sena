<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'mensaje' => 'Hola SENA - Mi primer proyecto Laravel'
    ]);
});
