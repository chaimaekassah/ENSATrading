<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;




class NotificationController extends Controller {
    public function index() {
         return response()->json(Notification::all()); 
        }
    public function store(Request $request) {
         return response()->json(Notification::create($request->all()), 201);
         }
    public function show($id) {
         return response()->json(Notification::findOrFail($id));
     }
    public function update(Request $request, $id) { 
        return response()->json(tap(Notification::findOrFail($id))->update($request->all())); 
    }
    public function destroy($id) {
         return response()->json(Notification::destroy($id)); 
    }
}