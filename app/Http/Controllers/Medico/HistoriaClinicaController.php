<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\HistoriaClinicaDetalle;

class HistoriaClinicaController extends Controller
{
    /**
     * Unified Patient Timeline (Expediente)
     */
    public function expediente(Persona $paciente)
    {
        // Generar QR Token si no lo tiene
        if (empty($paciente->qr_token)) {
            $paciente->update(['qr_token' => \Illuminate\Support\Str::uuid()]);
        }

        $paciente->load([
            'historiaClinica.detalles.medico',
            'citas.medico',
            'recetas.detalles.articulo',
            'solicitudesLaboratorio.detalles.examen',
            'solicitudesEcografia.medico'
        ]);

        // Consolidar eventos en una colección única para el timeline
        $timeline = collect();

        // 1. Evoluciones Clínicas
        if ($paciente->historiaClinica) {
            foreach ($paciente->historiaClinica->detalles as $detalle) {
                $timeline->push([
                    'tipo' => 'EVOLUCION',
                    'fecha' => \Carbon\Carbon::parse($detalle->fecha_consulta),
                    'titulo' => 'Evolución Médica',
                    'subtitulo' => 'Médico: ' . $detalle->medico->nombre_completo,
                    'contenido' => $detalle->motivo_consulta,
                    'detalle' => $detalle,
                    'color' => 'blue'
                ]);
            }
        }

        // 2. Citas
        foreach ($paciente->citas as $cita) {
            $timeline->push([
                'tipo' => 'CITA',
                'fecha' => \Carbon\Carbon::parse($cita->fecha_cita),
                'titulo' => 'Cita Programada - ' . $cita->estado,
                'subtitulo' => 'Médico: ' . $cita->medico->nombre_completo . ' (' . $cita->hora_inicio . ')',
                'contenido' => $cita->observaciones,
                'detalle' => $cita,
                'color' => 'indigo'
            ]);
        }

        // 3. Recetas
        foreach ($paciente->recetas as $receta) {
            $timeline->push([
                'tipo' => 'RECETA',
                'fecha' => \Carbon\Carbon::parse($receta->fecha_emision),
                'titulo' => 'Receta Médica Emitida',
                'subtitulo' => 'Médico: ' . $receta->medico->nombre_completo,
                'contenido' => $receta->indicaciones_generales,
                'detalle' => $receta,
                'color' => 'green'
            ]);
        }

        // 4. Laboratorio
        foreach ($paciente->solicitudesLaboratorio as $lab) {
            $timeline->push([
                'tipo' => 'LABORATORIO',
                'fecha' => \Carbon\Carbon::parse($lab->fecha_solicitud),
                'titulo' => 'Solicitud de Laboratorio - ' . $lab->estado,
                'subtitulo' => 'Solicitado por: ' . $lab->medico->nombre_completo,
                'contenido' => $lab->observaciones,
                'detalle' => $lab,
                'color' => 'yellow'
            ]);
        }

        // 5. Ecografías
        foreach ($paciente->solicitudesEcografia as $eco) {
            $timeline->push([
                'tipo' => 'ECOGRAFIA',
                'fecha' => \Carbon\Carbon::parse($eco->fecha_solicitud),
                'titulo' => 'Solicitud de Imágenes - ' . $eco->estado,
                'subtitulo' => 'Solicitado por: ' . $eco->medico->nombre_completo,
                'contenido' => $eco->observaciones,
                'detalle' => $eco,
                'color' => 'purple'
            ]);
        }

        $timeline = $timeline->sortByDesc('fecha');

        return view('medico.historias.expediente', compact('paciente', 'timeline'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('historias-clinicas.index');
        
        $user = auth()->user();
        $query = HistoriaClinicaDetalle::with(['historiaClinica.paciente', 'medico']);

        // Si es médico, solo ver sus propias evoluciones
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_id', $user->persona_id);
        }

        $historias = $query->latest()->paginate(10);
        return view('medico.historias.index', compact('historias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('historias-clinicas.create');

        $historias = \App\Models\HistoriaClinica::with('paciente')->get();
        $user = auth()->user();

        // Si es médico, preseleccionar su ID
        $medicoPreselected = null;
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $medicoPreselected = $user->persona_id;
        }

        $medicos = \App\Models\Persona::where('tipo', 'MEDICO')->get();
        return view('medico.historias.create', compact('historias', 'medicos', 'medicoPreselected'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('historias-clinicas.create');

        $validated = $request->validate([
            'historia_clinica_id' => 'required|exists:historias_clinicas,id',
            'medico_id' => 'required|exists:personas,id',
            'fecha_consulta' => 'required|date',
            'motivo_consulta' => 'required|string',
            'enfermedad_actual' => 'required|string',
            'diagnostico_presuntivo' => 'required|string',
            'tratamiento' => 'required|string',
        ]);

        \App\Models\HistoriaClinicaDetalle::create($validated + ['observaciones' => $request->observaciones]);

        return redirect()->route('historias.index')->with('success', 'Evolución clínica registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorize('historias-clinicas.index');
    }

    /**
     * Show the form for edit the specified resource.
     */
    public function edit(\App\Models\HistoriaClinicaDetalle $historia)
    {
        $this->authorize('historias-clinicas.edit');

        $user = auth()->user();

        // Si es médico, verificar que sea el autor de la evolución
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($historia->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para editar esta evolución clínica.');
            }
        }

        $historias = \App\Models\HistoriaClinica::with('paciente')->get();
        $medicos = \App\Models\Persona::where('tipo', 'MEDICO')->get();
        return view('medico.historias.edit', compact('historia', 'historias', 'medicos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\HistoriaClinicaDetalle $historia)
    {
        $this->authorize('historias-clinicas.edit');

        $user = auth()->user();

        // Si es médico, verificar que sea el autor de la evolución
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($historia->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para actualizar esta evolución clínica.');
            }
        }

        $validated = $request->validate([
            'historia_clinica_id' => 'required|exists:historias_clinicas,id',
            'medico_id' => 'required|exists:personas,id',
            'fecha_consulta' => 'required|date',
            'motivo_consulta' => 'required|string',
            'enfermedad_actual' => 'required|string',
            'diagnostico_presuntivo' => 'required|string',
            'tratamiento' => 'required|string',
        ]);

        $historia->update($validated + ['observaciones' => $request->observaciones]);

        return redirect()->route('historias.index')->with('success', 'Evolución clínica actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\HistoriaClinicaDetalle $historia)
    {
        $this->authorize('historias-clinicas.delete');

        $user = auth()->user();

        // Si es médico, verificar que sea el autor de la evolución
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($historia->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para eliminar esta evolución clínica.');
            }
        }

        $historia->delete();
        return redirect()->route('historias.index')->with('success', 'Evolución clínica eliminada.');
    }
}
