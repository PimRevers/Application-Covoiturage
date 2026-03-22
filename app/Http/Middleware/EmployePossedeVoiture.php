<?php

namespace App\Http\Middleware;

use App\Models\Employe;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployePossedeVoiture
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $employe = Employe::findorFail($request->route('employe'));

        if (!$employe || $employe->voitures()->count() === 0) {
            return redirect()->route('employes.voiture.create', $request->route('employe'));
        }

        return $next($request);
    }
}
