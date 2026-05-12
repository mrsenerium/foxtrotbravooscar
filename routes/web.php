<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FBOController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('fbo', FBOController::class)->only([
    'index', 'create', 'store', 'show', 'edit', 'update', 'destroy'
]);