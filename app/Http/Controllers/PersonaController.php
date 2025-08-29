<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\PersonaTelefono;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;


class PersonaController extends Controller
{
    public function Listar(Request $request)
    {
        $personas = Persona::with('telefonos')->get();
        return $personas;
    }

    private function validar($request){
         $validation = Validator::make($request->all(),[
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefonos' => 'required|array|min:1',
        ]);

        if($validation->fails())
            throw new \Exception('Debe proporcionar al menos un teléfono');
        
        return true;
    }

    public function Crear(Request $request)
    {
        try{
            $this->validar($request);
            DB::beginTransaction();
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

            DB::commit();
            return response()->json(['message' => 'Persona creada exitosamente'], 201);

        }
        catch(\Exception $e){
            return response()->json(['error' => $e->getMessage()], 400);
        }
        catch(UniqueConstraintViolationException $e){
            DB::rollBack();
            Log::error('Error al crear la persona: ' . $e->getMessage());
            return response()->json(['error' => 'Error al crear la persona'], 500);
        }
        
    }
}
