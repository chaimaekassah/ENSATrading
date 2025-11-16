<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller {
    public function index() {
         return response()->json(Transaction::all());
         }
    public function store(Request $request) { 
        return response()->json(Transaction::create($request->all()), 201);
     }
    public function show($id) { 
        return response()->json(Transaction::findOrFail($id));
     }
    public function update(Request $request, $id) { 
        return response()->json(tap(Transaction::findOrFail($id))->update($request->all()));
     }
    public function destroy($id) {
         return response()->json(Transaction::destroy($id));
     }
}
