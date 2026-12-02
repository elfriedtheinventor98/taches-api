<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TacheController;

Route::apiResource('taches', TacheController::class);
