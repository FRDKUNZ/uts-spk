<?php

use App\Http\Controllers\Api\HasilController;
use Illuminate\Support\Facades\Route;

Route::get('/hasil', HasilController::class)->name('api.hasil');
