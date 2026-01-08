<?php

use Illuminate\Support\Facades\Route;

Route::get('/secreto', function () {
    return "¡Felicidades! Has entrado con la palabra correcta.";
})->middleware('verificar_palabra');
