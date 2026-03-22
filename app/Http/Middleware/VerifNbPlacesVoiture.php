<?php

namespace App\Http\Middleware;

use App\Models\Voiture;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifNbPlacesVoiture
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $vehicule = Voiture::findorFail($request->route('vehicule'));

        if (!$vehicule) {
            return redirect()->route('employes.index');
        }

        if ($vehicule->nbr_places >= 8) {
            return redirect()->route('employes.show', $vehicule->employe_id)
                ->with('error', 'Visualisation des bus en cours');
        }

        return $next($request);
    }
}
