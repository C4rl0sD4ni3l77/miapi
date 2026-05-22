<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    // Mostrar todas las personas
    public function index()
    {
        return Persona::all();
    }

    // Crear una nueva persona
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:personas,email',
        ]);

        return Persona::create($request->all());
    }

    // Mostrar una persona específica
    public function show(Persona $persona)
    {
        return $persona;
    }

    // Actualizar una persona
    public function update(Request $request, Persona $persona)
    {
        $persona->update($request->all());

        return $persona;
    }

    // Eliminar una persona
    public function destroy(Persona $persona)
    {
        $persona->delete();

        return response()->json([
            'mensaje' => 'Persona eliminada correctamente'
        ]);
    }
}