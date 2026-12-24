<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\RecetaMedica;
use App\Models\SolicitudLaboratorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    /**
     * Cambiar el perfil de paciente activo dentro de la cuenta familiar.
     */
    public function switchProfile(\App\Models\Persona $persona)
    {
        $user = auth()->user();

        // Validar que el usuario tenga permiso para ver a este paciente
        if (!$user->personas()->where('personas.id', $persona->id)->exists() && !$user->hasRole('admin')) {
            abort(403, 'No tienes permiso para acceder a este perfil.');
        }

        // Guardar el ID del paciente activo en la sesión
        session(['active_patient_id' => $persona->id]);

        return back()->with('success', 'Perfil cambiado a: ' . $persona->nombre_completo);
    }

    /**
     * Obtener el ID del paciente activo (de la sesión o el predeterminado).
     */
    private function getActivePatientId()
    {
        return session('active_patient_id', auth()->user()->persona_id);
    }

    /**
     * Ver mis citas (como paciente)
     */
    public function misCitas()
    {
        $user = Auth::user();
        if (!$user->hasRole('paciente') && !$user->hasRole('admin')) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }
        
        $pacienteId = $this->getActivePatientId();

        if (!$pacienteId) {
            return redirect()->route('dashboard')->with('error', 'No tienes un perfil de paciente asociado.');
        }

        $citas = Cita::where('paciente_id', $pacienteId)
            ->with(['medico', 'especialidad', 'sucursal'])
            ->orderBy('fecha_cita', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->paginate(10);

        return view('paciente.citas.index', compact('citas'));
    }

    /**
     * Ver mis recetas (como paciente)
     */
    public function misRecetas()
    {
        $user = Auth::user();
        if (!$user->hasRole('paciente') && !$user->hasRole('admin')) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        $pacienteId = $this->getActivePatientId();

        if (!$pacienteId) {
            return redirect()->route('dashboard')->with('error', 'No tienes un perfil de paciente asociado.');
        }

        $recetas = RecetaMedica::where('paciente_id', $pacienteId)
            ->with(['medico', 'detalles.articulo'])
            ->orderBy('fecha_emision', 'desc')
            ->paginate(10);

        return view('paciente.recetas.index', compact('recetas'));
    }

    /**
     * Descargar PDF de mi receta
     */
    public function descargarReceta($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('paciente') && !$user->hasRole('admin')) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        $pacienteId = $this->getActivePatientId();

        $receta = RecetaMedica::with(['paciente', 'medico', 'detalles.articulo'])
            ->where('id', $id)
            ->where('paciente_id', $pacienteId)
            ->firstOrFail();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('medico.recetas.pdf', compact('receta'));

        return $pdf->download('receta-' . $receta->id . '.pdf');
    }

    /**
     * Ver mis laboratorios (como paciente)
     */
    public function misLaboratorios()
    {
        $user = Auth::user();
        if (!$user->hasRole('paciente') && !$user->hasRole('admin')) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        $pacienteId = $this->getActivePatientId();

        if (!$pacienteId) {
            return redirect()->route('dashboard')->with('error', 'No tienes un perfil de paciente asociado.');
        }

        $laboratorios = SolicitudLaboratorio::where('paciente_id', $pacienteId)
            ->with(['detalles.examen', 'medico'])
            ->orderBy('fecha_solicitud', 'desc')
            ->paginate(10);

        return view('paciente.laboratorios.index', compact('laboratorios'));
    }

    /**
     * Ver mi historia clínica (como paciente)
     */
    public function miHistoria()
    {
        $user = Auth::user();
        if (!$user->hasRole('paciente') && !$user->hasRole('admin')) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        $pacienteId = $this->getActivePatientId();

        if (!$pacienteId) {
            return redirect()->route('dashboard')->with('error', 'No tienes un perfil de paciente asociado.');
        }

        $paciente = \App\Models\Persona::with([
            'historiaClinica.detalles.medico',
            'citas.medico',
            'recetas.detalles.articulo',
            'solicitudesLaboratorio.detalles.examen'
        ])->find($pacienteId);

        if ($paciente && !$paciente->qr_token) {
            $paciente->qr_token = \Illuminate\Support\Str::random(32);
            $paciente->save();
        }

        if (!$paciente || !$paciente->historiaClinica) {
            return view('paciente.historia.empty');
        }

        return view('paciente.historia.show', compact('paciente'));
    }
}