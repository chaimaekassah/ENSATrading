<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous que le modèle User est importé correctement
use Illuminate\Http\Request;
use App\Models\Signal_social;

class Signal_socialController extends Controller {
    public function index() { return response()->json(Signal_social::all()); }
    public function store(Request $request) { return response()->json(Signal_social::create($request->all()), 201); }
    public function show($id) { return response()->json(Signal_social::findOrFail($id)); }
    public function update(Request $request, $id) { return response()->json(tap(Signal_social::findOrFail($id))->update($request->all())); }
    public function destroy($id) { return response()->json(Signal_social::destroy($id)); }
}