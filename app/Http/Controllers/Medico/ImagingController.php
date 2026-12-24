<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Ecografia;
use App\Models\SolicitudEcografia;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImagingController extends Controller
{
    public function index()
    {
        $this->authorize('ecografias.index');
        $user = auth()->user();
        $query = SolicitudEcografia::with(['paciente', 'medico']);

        // Si es médico, solo ver sus propias solicitudes
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_solicitante_id', $user->persona_id);
        }

        $solicitudes = $query->orderBy('fecha_solicitud', 'desc')->paginate(10);
        return view('medico.ecografias.index', compact('solicitudes'));
    }

    public function create()
    {
        $this->authorize('ecografias.create');
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $ecografias = Ecografia::where('activo', true)->get();
        return view('medico.ecografias.create', compact('pacientes', 'medicos', 'ecografias'));
    }

    public function store(Request $request)
    {
        $this->authorize('ecografias.create');
        $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_solicitante_id' => 'required|exists:personas,id',
            'fecha_solicitud' => 'required|date',
        ]);

        SolicitudEcografia::create([
            'paciente_id' => $request->paciente_id,
            'medico_solicitante_id' => $request->medico_solicitante_id,
            'fecha_solicitud' => $request->fecha_solicitud,
            'estado' => 'PENDIENTE',
            'observaciones' => $request->observaciones,
            'usuario_id' => Auth::id(),
        ]);

        return redirect()->route('ecografias.index')->with('success', 'Solicitud creada correctamente.');
    }

    public function show($id)
    {
        $this->authorize('ecografias.index');
        $solicitud = SolicitudEcografia::with(['paciente', 'medico'])->findOrFail($id);
        return view('medico.ecografias.show', compact('solicitud'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('ecografias.edit');
        $solicitud = SolicitudEcografia::findOrFail($id);
        
        // Aquí se podría manejar la subida de archivos (informe e imagen)
        $solicitud->update([
            'estado' => 'REALIZADA',
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('ecografias.index')->with('success', 'Solicitud actualizada.');
    }
}
