<?php

use App\Http\Controllers\Api\PropertyMapController;
use Illuminate\Support\Facades\Route;

Route::get('/properties', [PropertyMapController::class, 'index']);
