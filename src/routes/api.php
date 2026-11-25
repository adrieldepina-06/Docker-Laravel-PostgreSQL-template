<?php

use Illuminate\Support\Facades\Route;

Route::get('/teste', function () {
    return response()->json([
        'mensagem' => 'API 1 a funcionar!',
        'estado' => 'OK'
    ]);
});
