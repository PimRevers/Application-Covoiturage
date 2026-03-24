<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeApiController extends Controller
{
    /**
     * GET /api/employes
     */
    public function index()
    {
        $employes = Employe::all();
        return $employes;
    }

    /**
     * GET /api/employes/{employe}
     */
    public function show(Employe $employe)
    {
        return Employe::findorFail($employe->id);
    }

    /**
     * POST /api/employes
     */
    public function store(Request $request)
    {
        $new_employe = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employes,email'],
        ]);

        $employe = Employe::create($new_employe);

        return response()->json($employe, 201);
    }

    /**
     * PUT/PATCH /api/employes/{employe}
     */
    public function update(Request $request, Employe $employe)
    {
        $employe = Employe::findOrFail($employe->id);
    
        $new_employe = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'prenom' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255',
                Rule::unique('employes', 'email')->ignore($employe->id),
            ],
        ]);

        $employe->update($new_employe);

        return response()->json($employe);
    }

    /**
     * DELETE /api/employes/{employe}
     */
    public function destroy(Employe $employe)
    {
        Employe::destroy($employe->id);

        return response()->json([
            'message' => 'Employe supprime avec succes.',
        ]);
    }
}
