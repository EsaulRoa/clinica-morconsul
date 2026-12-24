<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\ExamenLaboratorio;
use App\Models\SolicitudLaboratorio;
use App\Models\SolicitudLaboratorioDetalle;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaboratorioController extends Controller
{
    public function index()
    {
        $this->authorize('laboratorio.index');
        $user = auth()->user();
        $query = SolicitudLaboratorio::with(['paciente', 'medico']);

        // Si es médico, solo ver sus propias solicitudes
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_solicitante_id', $user->persona_id);
        }

        $solicitudes = $query->orderBy('fecha_solicitud', 'desc')->paginate(10);
        return view('medico.laboratorio.index', compact('solicitudes'));
    }

    public function create()
    {
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $examenes = ExamenLaboratorio::where('activo', true)->get();
        return view('medico.laboratorio.create', compact('pacientes', 'medicos', 'examenes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_solicitante_id' => 'required|exists:personas,id',
            'fecha_solicitud' => 'required|date',
            'examenes' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $solicitud = SolicitudLaboratorio::create([
                'paciente_id' => $request->paciente_id,
                'medico_solicitante_id' => $request->medico_solicitante_id,
                'fecha_solicitud' => $request->fecha_solicitud,
                'estado' => 'PENDIENTE',
                'observaciones' => $request->observaciones,
                'usuario_id' => Auth::id(),
            ]);

            foreach ($request->examenes as $examen_id) {
                SolicitudLaboratorioDetalle::create([
                    'solicitud_laboratorio_id' => $solicitud->id,
                    'examen_laboratorio_id' => $examen_id,
                ]);
            }

            DB::commit();
            return redirect()->route('laboratorio.index')->with('success', 'Solicitud creada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear la solicitud: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $solicitud = SolicitudLaboratorio::with(['paciente', 'medico', 'detalles.examen'])->findOrFail($id);
        return view('medico.laboratorio.show', compact('solicitud'));
    }

    public function registrarResultados(Request $request, $id)
    {
        $this->authorize('laboratorio.edit');
        $solicitud = SolicitudLaboratorio::findOrFail($id);
        
        foreach ($request->resultados as $detalle_id => $resultado) {
            $detalle = SolicitudLaboratorioDetalle::findOrFail($detalle_id);
            $detalle->update([
                'resultado' => $resultado,
            ]);
        }

        $solicitud->update(['estado' => 'COMPLETADO']);

        return redirect()->route('laboratorio.show', $id)->with('success', 'Resultados registrados correctamente.');
    }
}

