<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaSearchController extends Controller
{
    public function searchPacientes(Request $request)
    {
        $term = $request->input('term', '');

        if (empty($term)) {
            return response()->json(['results' => []]);
        }

        $pacientes = Persona::where('tipo', 'PACIENTE')
            ->where(function ($query) use ($term) {
                $query->where('nombres', 'like', "%{$term}%")
                      ->orWhere('apellidos', 'like', "%{$term}%")
                      ->orWhere('documento_numero', 'like', "%{$term}%");
            })
            ->select('id', 'nombres', 'apellidos', 'documento_numero')
            ->take(15)
            ->get();

        $results = $pacientes->map(function ($paciente) {
            return [
                'id' => $paciente->id,
                'text' => $paciente->nombre_completo . ' (DNI: ' . $paciente->documento_numero . ')',
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function searchMedicos(Request $request)
    {
        $term = $request->input('term', '');

        if (empty($term)) {
            return response()->json(['results' => []]);
        }

        $medicos = Persona::where('tipo', 'MEDICO')
            ->where(function ($query) use ($term) {
                $query->where('nombres', 'like', "%{$term}%")
                      ->orWhere('apellidos', 'like', "%{$term}%");
            })
            ->select('id', 'nombres', 'apellidos')
            ->take(15)
            ->get();

        $results = $medicos->map(function ($medico) {
            return [
                'id' => $medico->id,
                'text' => $medico->nombre_completo,
            ];
        });

        return response()->json(['results' => $results]);
    }
}
