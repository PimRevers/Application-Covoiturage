<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules = Voiture::all();
        return $vehicules;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $new_vehicule = $request->validate([
            'modele' => 'required|string',
            'nbr_places' => 'required|integer',
            'employe_id' => 'required|exists:employes,id'
        ]);

        Voiture::create($new_vehicule);

        return redirect()->route('employes.show', $new_vehicule['employe_id']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicule = Voiture::with('employe')->findOrFail($id);
        return view('voitures.show', compact('vehicule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voiture $vehicule)
    {
        $updated_data = $request->validate([
            'modele' => 'sometimes|string',
            'nbr_places' => 'sometimes|integer',
            'employe_id' => 'sometimes|exists:employes,id'
        ]);

        $vehicule->update($updated_data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
     {
        $vehicule = Voiture::findOrFail($id);
         $vehicule->delete();
    }

    /**
      * Récupérer le propriétaire d'un véhicule donné
    */
    public function Proprietaire($id)
    {
        $vehicule = Voiture::findOrFail($id);
        return $vehicule->employe;
    }

    /**
     * Récupérer tous les trajets pour un véhicule donné
     */
    public function Trajets($id)
    {
        $vehicule = Voiture::findOrFail($id);
        return $vehicule->trajets;
    }

    /**
     * Lister tous les véhicules pour un modèle donné
     */
    public function ListeVehiculesModele($modele)
    {
        $vehicules = Voiture::where('modele', $modele)->get();

        return [
            'modele' => $modele,
            'nombre_vehicules' => $vehicules->count(),
            'vehicules' => $vehicules,
        ];
    }
}
