<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous que le modèle User est importé correctement
use Illuminate\Http\Request;
use App\Models\Actif_order;

class Actif_orderController extends Controller {
    public function index() { return response()->json(Actif_order::all()); }
    public function store(Request $request) { return response()->json(Actif_order::create($request->all()), 201); }
    public function show($id) { return response()->json(Actif_order::findOrFail($id)); }
    public function update(Request $request, $id) { return response()->json(tap(Actif_order::findOrFail($id))->update($request->all())); }
    public function destroy($id) { return response()->json(Actif_order::destroy($id)); }
}
