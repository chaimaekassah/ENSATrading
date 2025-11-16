<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous que le modèle User est importé correctement
use Illuminate\Http\Request;
use App\Models\Actif;

class ActifController extends Controller
{
    // 1️⃣ Liste des actifs
    public function index()
    {
        $actifs = Actif::all();
        return response()->json($actifs);
    }

    // 2️⃣ Afficher un actif spécifique
    public function show($id)
    {
        $actif = Actif::find($id);
        if (!$actif) {
            return response()->json(['message' => 'Actif non trouvé'], 404);
        }
        return response()->json($actif);
    }

    // 3️⃣ Ajouter un nouvel actif
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'valeur' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $actif = Actif::create($request->all());
        return response()->json($actif, 201);
    }

    // 4️⃣ Mettre à jour un actif
    public function update(Request $request, $id)
    {
        $actif = Actif::find($id);
        if (!$actif) {
            return response()->json(['message' => 'Actif non trouvé'], 404);
        }

        $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'valeur' => 'sometimes|required|numeric',
            'description' => 'nullable|string',
        ]);

        $actif->update($request->all());
        return response()->json($actif);
    }

    // 5️⃣ Supprimer un actif
    public function destroy($id)
    {
        $actif = Actif::find($id);
        if (!$actif) {
            return response()->json(['message' => 'Actif non trouvé'], 404);
        }

        $actif->delete();
        return response()->json(['message' => 'Actif supprimé avec succès']);
    }
}
