<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous que le modèle User est importé correctement
use Illuminate\Http\Request;
use App\Models\Moyen_paiement;


class Moyen_paiementController extends Controller {
    public function index() { return response()->json(Moyen_paiement::all()); }
    public function store(Request $request) { return response()->json(Moyen_paiement::create($request->all()), 201); }
    public function show($id) { return response()->json(Moyen_paiement::findOrFail($id)); }
    public function update(Request $request, $id) { return response()->json(tap(Moyen_paiement::findOrFail($id))->update($request->all())); }
    public function destroy($id) { return response()->json(Moyen_paiement::destroy($id)); }
}