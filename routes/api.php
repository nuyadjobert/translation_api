<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TranslationController;

Route::post('/translate', [TranslationController::class, 'translate']);