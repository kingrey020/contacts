<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContaController;

Route::get('/', [ContactController::class, 'index']);