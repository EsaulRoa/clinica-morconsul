<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Hospitalization;
use App\Models\Persona;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class HospitalizacionController extends Controller
{
    public function index()
    {
        $this->authorize('hospitalizacion.index');
        $user = auth()->user();
        $query = Hospitalization::with(['paciente', 'medico', 'sucursal']);

        // Si es médico, solo ver sus propias hospitalizaciones
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_tratante_id', $user->persona_id);
        }

        $hospitalizaciones = $query->orderBy('fecha_ingreso', 'desc')->paginate(10);
        return view('medico.hospitalizacion.index', compact('hospitalizaciones'));
    }

    public function create()
    {
        $this->authorize('hospitalizacion.create');
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $sucursales = Sucursal::all();
        return view('medico.hospitalizacion.create', compact('pacientes', 'medicos', 'sucursales'));
    }

    public function store(Request $request)
    {
        $this->authorize('hospitalizacion.create');
        $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_tratante_id' => 'required',
            'sucursal_id' => 'required',
            'numero_habitacion' => 'required|string|max:10',
            'fecha_ingreso' => 'required|date',
            'hora_ingreso' => 'required',
            'motivo_ingreso' => 'required|string',
        ]);

        Hospitalization::create(array_merge($request->all(), ['estado' => 'INTERNADO']));

        return redirect()->route('hospitalizacion.index')->with('success', 'Ingreso de hospitalización registrado.');
    }

    public function show($id)
    {
        $this->authorize('hospitalizacion.index');
        $hospitalizacion = Hospitalization::with(['paciente', 'medico', 'sucursal'])->findOrFail($id);
        return view('medico.hospitalizacion.show', compact('hospitalizacion'));
    }

    public function alta(Request $request, $id)
    {
        $this->authorize('hospitalizacion.edit');
        $hospitalizacion = Hospitalization::findOrFail($id);
        $hospitalizacion->update([
            'fecha_alta' => $request->fecha_alta ?? date('Y-m-d'),
            'hora_alta' => $request->hora_alta ?? date('H:i'),
            'estado' => 'ALTA',
            'observaciones' => $request->observaciones
        ]);

        return redirect()->route('hospitalizacion.index')->with('success', 'Alta médica registrada.');
    }
}
