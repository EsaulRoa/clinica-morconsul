<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HistoriaClinica;
use App\Models\Persona;

class HistoriaClinicaBaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $historias = HistoriaClinica::with('paciente')->latest()->paginate(15);
        return view('medico.historias_base.index', compact('historias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pacientes = Persona::where('tipo', 'PACIENTE')
            ->whereDoesntHave('historiaClinica')
            ->get();
        
        // Generar siguiente número de historia
        $ultimaHistoria = HistoriaClinica::latest('id')->first();
        $siguienteNumero = $ultimaHistoria ? (intval(substr($ultimaHistoria->numero_historia, 3)) + 1) : 1;
        $numeroHistoria = 'HC-' . str_pad($siguienteNumero, 6, '0', STR_PAD_LEFT);
        
        return view('medico.historias_base.create', compact('pacientes', 'numeroHistoria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paciente_id' => 'required|exists:personas,id|unique:historias_clinicas,paciente_id',
            'antecedentes' => 'nullable|string',
            'alergias' => 'nullable|string',
            'medicamentos_actuales' => 'nullable|string',
        ]);

        // Generar número de historia automáticamente
        $ultimaHistoria = HistoriaClinica::latest('id')->first();
        $siguienteNumero = $ultimaHistoria ? (intval(substr($ultimaHistoria->numero_historia, 3)) + 1) : 1;
        $numeroHistoria = 'HC-' . str_pad($siguienteNumero, 6, '0', STR_PAD_LEFT);
        
        $validated['numero_historia'] = $numeroHistoria;

        HistoriaClinica::create($validated);

        return redirect()->route('historias-base.index')->with('success', 'Historia Clínica creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(HistoriaClinica $historiasBase)
    {
        $historiasBase->load(['paciente', 'detalles.medico']);
        return view('medico.historias_base.show', compact('historiasBase'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HistoriaClinica $historiasBase)
    {
        return view('medico.historias_base.edit', compact('historiasBase'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HistoriaClinica $historiasBase)
    {
        $validated = $request->validate([
            'antecedentes' => 'nullable|string',
            'alergias' => 'nullable|string',
            'medicamentos_actuales' => 'nullable|string',
        ]);

        $historiasBase->update($validated);

        return redirect()->route('historias-base.index')->with('success', 'Historia Clínica actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HistoriaClinica $historiasBase)
    {
        $historiasBase->delete();
        return redirect()->route('historias-base.index')->with('success', 'Historia Clínica eliminada.');
    }
}
