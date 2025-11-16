<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous que le modèle User est importé correctement
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller {
    public function index() {
         return response()->json(Order::all()); 
        }
    public function store(Request $request) {
         return response()->json(Order::create($request->all()), 201); 
        }
    public function show($id) { 
        return response()->json(Order::findOrFail($id));
     }
    public function update(Request $request, $id) { 
        return response()->json(tap(Order::findOrFail($id))->update($request->all())); 
    }
    public function destroy($id) {
         return response()->json(Order::destroy($id));
         }
}