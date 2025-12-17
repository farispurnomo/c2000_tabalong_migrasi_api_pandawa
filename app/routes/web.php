<?php

use App\Http\Controllers\MigrasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MigrasiController::class, 'index']);
