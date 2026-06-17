<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ContactosConnection;
use App\Http\Resources\ContactoResource;
use App\Models\Contacto;
use Illuminate\Support\Facades\Validator; // 👈 IMPORTANTE: Agrega esta línea arriba

class ContactoController extends Controller
{
    public function index() {
        return response()->json(\App\Models\Contacto::all(), 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);
        $contacto = \App\Models\Contacto::create($validated);
        return response()->json($contacto, 201);
    }

    public function show($id) {
        $contacto = \App\Models\Contacto::find($id);
        if (!$contacto) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($contacto, 200);
    }

    public function update(Request $request, $id) {
        $contacto = \App\Models\Contacto::find($id);
        if (!$contacto) return response()->json(['message' => 'No encontrado'], 404);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);
        
        $contacto->update($validated);
        return response()->json($contacto, 200);
    }

    public function destroy($id) {
        $contacto = \App\Models\Contacto::find($id);
        if (!$contacto) return response()->json(['message' => 'No encontrado'], 404);
        $contacto->delete();
        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}