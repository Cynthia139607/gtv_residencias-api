<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GtvResidenciaController;

Route::apiResource('gtv-residencias', GtvResidenciaController::class);