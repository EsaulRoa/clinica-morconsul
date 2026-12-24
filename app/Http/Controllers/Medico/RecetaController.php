<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\RecetaMedica;
use App\Models\Persona;
use App\Models\Cita;
use App\Models\Articulo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    /**
     * Download PDF for a recipe.
     */
    public function downloadPdf(RecetaMedica $receta)
    {
        $receta->load(['paciente', 'medico', 'detalles.articulo']);
        
        $pdf = Pdf::loadView('medico.recetas.pdf', compact('receta'));
        
        return $pdf->download('receta-' . $receta->id . '.pdf');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = RecetaMedica::with(['paciente', 'medico']);

        // Si es médico, solo ver sus propias recetas
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            $query->where('medico_id', $user->persona_id);
        }

        $recetas = $query->latest()->paginate(10);
        return view('medico.recetas.index', compact('recetas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $citas = Cita::with('paciente')->where('estado', 'PENDIENTE')->get();
        $articulos = Articulo::all();
        return view('medico.recetas.create', compact('pacientes', 'medicos', 'citas', 'articulos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_id' => 'required|exists:personas,id',
            'fecha_emision' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $receta = RecetaMedica::create([
                'paciente_id' => $validated['paciente_id'],
                'medico_id' => $validated['medico_id'],
                'cita_id' => $request->cita_id,
                'fecha_emision' => $validated['fecha_emision'],
                'indicaciones_generales' => $request->indicaciones_generales,
                'estado' => 'ACTIVA',
                'usuario_id' => Auth::id(),
            ]);

            foreach ($request->items as $item) {
                $receta->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'dosis' => $item['dosis'] ?? '',
                    'frecuencia' => $item['frecuencia'] ?? '',
                    'duracion' => $item['duracion'] ?? '',
                    'indicaciones' => $item['indicaciones'] ?? '',
                ]);
            }
        });

        return redirect()->route('recetas.index')->with('success', 'Receta emitida correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RecetaMedica $receta)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Si es médico, verificar que sea el autor de la receta
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($receta->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para editar esta receta médica.');
            }
        }

        $receta->load('detalles.articulo');
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $articulos = Articulo::where('activo', true)->get();
        return view('medico.recetas.edit', compact('receta', 'pacientes', 'medicos', 'articulos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RecetaMedica $receta)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Si es médico, verificar que sea el autor de la receta
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($receta->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para actualizar esta receta médica.');
            }
        }

        $validated = $request->validate([
            'paciente_id' => 'required|exists:personas,id',
            'medico_id' => 'required|exists:personas,id',
            'fecha' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $receta, $validated) {
            $receta->update([
                'paciente_id' => $validated['paciente_id'],
                'medico_id' => $validated['medico_id'],
                'fecha_emision' => $validated['fecha'],
                'indicaciones_generales' => $request->indicaciones_generales,
            ]);

            $receta->detalles()->delete();

            foreach ($request->items as $item) {
                $receta->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'dosis' => $item['dosis'] ?? '',
                    'frecuencia' => $item['frecuencia'] ?? '',
                    'duracion' => $item['duracion'] ?? '',
                    'indicaciones' => $item['indicaciones'] ?? '',
                ]);
            }
        });

        return redirect()->route('recetas.index')->with('success', 'Receta actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RecetaMedica $receta)
    {
        $this->authorize('recetas.delete');
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Si es médico, verificar que sea el autor de la receta
        if ($user->hasRole('medico') && !$user->hasRole('admin')) {
            if ($receta->medico_id !== $user->persona_id) {
                abort(403, 'No tienes autorización para eliminar esta receta médica.');
            }
        }

        $receta->detalles()->delete();
        $receta->delete();
        return redirect()->route('recetas.index')->with('success', 'Receta eliminada.');
    }
}
