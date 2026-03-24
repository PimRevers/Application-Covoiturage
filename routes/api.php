<?php

use App\Http\Controllers\Api\EmployeApiController;
use App\Http\Controllers\Api\VehiculeApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('employes', EmployeApiController::class)
    ->names('api.employes');

Route::apiResource('vehicules', VehiculeApiController::class)
    ->names('api.vehicules');

// Routes personnalisees pour vehicules
Route::get('vehicules/{vehicule}/employe', [VehiculeApiController::class, 'proprietaire'])
    ->name('api.vehicules.proprietaire');

Route::get('vehicules/{vehicule}/trajets', [VehiculeApiController::class, 'trajets'])
    ->name('api.vehicules.trajets');

Route::get('vehicules/modele/{modele}', [VehiculeApiController::class, 'listeVehiculesModele'])
    ->name('api.vehicules.modele');
