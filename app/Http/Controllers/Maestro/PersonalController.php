<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use Illuminate\Support\Facades\Storage;

class PersonalController extends Controller
{
    /**
     * Display a listing of the resource by type.
     */
    public function index($tipo)
    {
        $tiposValidos = ['MEDICO', 'PROVEEDOR', 'ENFERMERA', 'SECRETARIA', 'PERSONAL'];
        
        if (!in_array(strtoupper($tipo), $tiposValidos)) {
            abort(404);
        }

        $tipoUpper = strtoupper($tipo);
        $personal = Persona::where('tipo', $tipoUpper)->latest()->paginate(15);
        
        $titulos = [
            'MEDICO' => 'Médicos',
            'PROVEEDOR' => 'Proveedores',
            'ENFERMERA' => 'Enfermeras',
            'SECRETARIA' => 'Secretarias',
            'PERSONAL' => 'Personal Varios'
        ];
        
        $titulo = $titulos[$tipoUpper];
        
        return view('maestro.personal.index', compact('personal', 'tipo', 'titulo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($tipo)
    {
        $tiposValidos = ['MEDICO', 'PROVEEDOR', 'ENFERMERA', 'SECRETARIA', 'PERSONAL'];
        
        if (!in_array(strtoupper($tipo), $tiposValidos)) {
            abort(404);
        }

        $tipoUpper = strtoupper($tipo);
        
        $titulos = [
            'MEDICO' => 'Médico',
            'PROVEEDOR' => 'Proveedor',
            'ENFERMERA' => 'Enfermera',
            'SECRETARIA' => 'Secretaria',
            'PERSONAL' => 'Personal Varios'
        ];
        
        $titulo = $titulos[$tipoUpper];
        
        return view('maestro.personal.create', compact('tipo', 'titulo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $tipo)
    {
        $validated = $request->validate([
            'documento_tipo' => 'required|string',
            'documento_numero' => 'required|string|unique:personas,documento_numero',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'razon_social' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['tipo'] = strtoupper($tipo);
        $validated['activo'] = true;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('personal/fotos', 'public');
        }

        Persona::create($validated);

        return redirect()->route('personal.index', $tipo)
            ->with('success', 'Registro creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($tipo, Persona $persona)
    {
        $titulos = [
            'MEDICO' => 'Médico',
            'PROVEEDOR' => 'Proveedor',
            'ENFERMERA' => 'Enfermera',
            'SECRETARIA' => 'Secretaria',
            'PERSONAL' => 'Personal Varios'
        ];
        
        $titulo = $titulos[strtoupper($tipo)];
        
        return view('maestro.personal.edit', compact('persona', 'tipo', 'titulo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $tipo, Persona $persona)
    {
        $validated = $request->validate([
            'documento_tipo' => 'required|string',
            'documento_numero' => 'required|string|unique:personas,documento_numero,' . $persona->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'razon_social' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|string',
            'activo' => 'boolean',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Eliminar foto anterior si existe
            if ($persona->foto) {
                Storage::disk('public')->delete($persona->foto);
            }
            $validated['foto'] = $request->file('foto')->store('personal/fotos', 'public');
        }

        $persona->update($validated);

        return redirect()->route('personal.index', $tipo)
            ->with('success', 'Registro actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($tipo, Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personal.index', $tipo)
            ->with('success', 'Registro eliminado correctamente.');
    }
}
