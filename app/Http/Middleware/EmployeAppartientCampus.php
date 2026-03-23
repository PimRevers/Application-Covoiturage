<?php

namespace App\Http\Middleware;

use App\Models\Employe;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeAppartientCampus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $employe = $request->route('employe');

        if (!$employe instanceof Employe) {
            $employe = Employe::findOrFail($employe);
        }

        if ($employe->campuses()->count() === 0) {
            return redirect()->route('employes.index')
                ->with('error', 'L\'employé doit appartenir à au moins un campus pour accéder à cette page.');
        }
    
        return $next($request);
    }
}
