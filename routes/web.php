<?php

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\VehiculeController;
use App\Models\Employe;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CRUD complet des employes (sans show, gere ci-dessous avec middleware).
Route::resource('employes', EmployeController::class)->except('show');

// Accessible uniquement si l'employe possede une voiture.
Route::get('employes/{employe}', [EmployeController::class, 'show'])
    ->middleware(['employe.appartient.campus', 'employe.possede.voiture'])
    ->name('employes.show');

// Accessible uniquement si l'employe n'a aucune voiture.
Route::get('employes/{employe}/voiture/create', function (Employe $employe) {
    return view('voitures.create', compact('employe'));
    })
    ->middleware('employe.appartient.campus')
    ->name('employes.voiture.create');

// Route show vehicule avec verification du nombre de places (< 8).
Route::get('vehicules/{vehicule}', [VehiculeController::class, 'show'])
    ->middleware('vehicule.verif.nb.places')
    ->name('vehicules.show');

// CRUD des vehicules sans show (gere ci-dessus avec middleware).
Route::resource('vehicules', VehiculeController::class)->except('show');