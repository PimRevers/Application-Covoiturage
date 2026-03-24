<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VehiculeApiController extends Controller
{
    /**
     * GET /api/vehicules
     */
    public function index()
    {
        $vehicules = Voiture::all();
        return $vehicules;
    }

    /**
     * GET /api/vehicules/{vehicule}
     */
    public function show(Voiture $vehicule)
    {
        return Voiture::findorFail($vehicule->id);
    }

    /**
     * POST /api/vehicules
     */
    public function store(Request $request)
    {
        $new_vehicule = $request->validate([
            'modele' => ['required', 'string', 'max:255'],
            'nbr_places' => ['required', 'integer', 'max:255'],
            'employe_id' => ['required', 'integer', 'exists:employes,id'],
        ]);

        $vehicule = Voiture::create($new_vehicule);

        return response()->json($vehicule, 201);
    }

    /**
     * PUT/PATCH /api/vehicules/{vehicule}
     */
    public function update(Request $request, Voiture $vehicule)
    {
        $vehicule = Voiture::findOrFail($vehicule->id);

        $new_vehicule = $request->validate([
            'modele' => ['sometimes', 'required', 'string', 'max:255'],
            'nbr_places' => ['sometimes', 'required', 'integer', 'max:255'],
            'employe_id' => ['sometimes', 'required', 'integer', 'exists:employes,id'],
        ]);

        $vehicule->update($new_vehicule);

        return response()->json($vehicule);
    }

    /**
     * DELETE /api/vehicules/{vehicule}
     */
    public function destroy(Voiture $vehicule)
    {
        Voiture::destroy($vehicule->id);

        return response()->json([
            'message' => 'Véhicule supprimé avec succès.',
        ]);
    }

    /**
     * GET /api/vehicules/{vehicule}/employe
     * Récupérer le propriétaire d'un véhicule
     */
    public function proprietaire(Voiture $vehicule): JsonResponse
    {
        $employe = $vehicule->employe;
        return response()->json($employe);
    }

    /**
     * GET /api/vehicules/{vehicule}/trajets
     * Récupère tous les trajets pour un véhicule donné
     */
    public function trajets(Voiture $vehicule): JsonResponse
    {
        $trajets = $vehicule->trajets()->get();
        return response()->json($trajets);
    }

    /**
     * GET /api/vehicules/modele/{modele}
     * Lister tous les véhicules pour un modèle donné
     */
    public function listeVehiculesModele(string $modele): JsonResponse
    {
        $vehicules = Voiture::where('modele', $modele)->get();

        return response()->json([
            'modele' => $modele,
            'nombre_vehicules' => $vehicules->count(),
            'vehicules' => $vehicules,
        ]);
    }
}