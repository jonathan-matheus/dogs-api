<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('dogs', controller: \App\Http\Controllers\api\DogController::class);
