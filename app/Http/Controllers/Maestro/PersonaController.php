<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Persona;
use Illuminate\Support\Facades\Storage;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('personas.index');
        $tipo = $request->query('tipo', 'paciente');
        $personas = Persona::where('tipo', $tipo)->latest()->paginate(10);
        
        return view('maestro.personas.index', compact('personas', 'tipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $this->authorize('personas.create');
        $tipo = $request->query('tipo', 'paciente');
        return view('maestro.personas.create', compact('tipo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('personas.create');
        $validated = $request->validate([
            'tipo' => 'required|string',
            'documento_tipo' => 'required|string',
            'documento_numero' => 'required|string|unique:personas,documento_numero',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('personas/fotos', 'public');
        }

        Persona::create($validated);

        return redirect()->route('personas.index', ['tipo' => $request->tipo])
            ->with('success', 'Persona creada correctamente.');
    }

    /**
     * Store a newly created resource in storage via AJAX.
     */
    public function storeQuick(Request $request)
    {
        try {
            $validated = $request->validate([
                'tipo' => 'required|string',
                'documento_tipo' => 'required|string',
                'documento_numero' => 'required|string|unique:personas,documento_numero',
                'nombres' => 'required|string|max:100',
                'apellidos' => 'nullable|string|max:100',
                'razon_social' => 'nullable|string|max:200',
                'direccion' => 'nullable|string|max:200',
            ]);

            $persona = Persona::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cliente registrado correctamente.',
                'data' => $persona
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Persona $persona)
    {
        $this->authorize('personas.edit');
        return view('maestro.personas.edit', compact('persona'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Persona $persona)
    {
        $this->authorize('personas.edit');
        $validated = $request->validate([
            'documento_tipo' => 'required|string',
            'documento_numero' => 'required|string|unique:personas,documento_numero,' . $persona->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($persona->foto) {
                Storage::disk('public')->delete($persona->foto);
            }
            $validated['foto'] = $request->file('foto')->store('personas/fotos', 'public');
        }

        $persona->update($validated);

        return redirect()->route('personas.index', ['tipo' => $persona->tipo])
            ->with('success', 'Persona actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Persona $persona)
    {
        $this->authorize('personas.delete');
        $tipo = strtolower($persona->tipo);
        $persona->delete();

        return redirect()->route('personas.index', ['tipo' => $tipo])
            ->with('success', 'Persona eliminada correctamente.');
    }
}
