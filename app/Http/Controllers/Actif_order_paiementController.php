<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actif_order_paiement;

class Actif_order_paiementController extends Controller 
{
    public function index() {
        return response()->json(Actif_order_paiement::all()); 
    }

    public function store(Request $request) {
        return response()->json(Actif_order_paiement::create($request->all()), 201);
    }

    public function show($id) {
        return response()->json(Actif_order_paiement::findOrFail($id));
    }

    public function update(Request $request, $id) {
        $actifOrderPaiement = Actif_order_paiement::findOrFail($id);
        $actifOrderPaiement->update($request->all());
        return response()->json($actifOrderPaiement);
    }

    public function destroy($id) {
        return response()->json(['deleted' => Actif_order_paiement::destroy($id)]);
    }
}

