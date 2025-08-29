<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\PersonaTelefono;

class PersonaController extends Controller
{
    public function Listar(Request $request)
    {
        $personas = Persona::with('telefonos')->get();
        return $personas;
    }

    public function Crear(Request $request)
    {
        $persona = new Persona();
        $persona->nombre = $request -> post('nombre');
        $persona->apellido = $request -> post('apellido');
        $persona->save();

        foreach ($request -> post('telefonos') as $telefono) {
            $personaTelefono = new PersonaTelefono();
            $personaTelefono->persona_id = $persona->id;
            $personaTelefono->telefono = $telefono;
            $personaTelefono->save();
        }

        return response()->json(['message' => 'Persona creada exitosamente'], 201);
    }
}
