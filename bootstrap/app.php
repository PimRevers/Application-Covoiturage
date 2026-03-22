<?php

use App\Http\Middleware\EmployeAppartientCampus;
use App\Http\Middleware\EmployePossedeVoiture;
use App\Http\Middleware\VerifNbPlacesVoiture;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'employe.possede.voiture' => EmployePossedeVoiture::class,
        ]);
        $middleware->alias([
            'employe.appartient.campus' => EmployeAppartientCampus::class,
        ]);
        $middleware->alias([
            'vehicule.verif.nb.places' => VerifNbPlacesVoiture::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
