<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Sucursal;

class SucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('sucursales.index');
        $sucursales = Sucursal::latest()->paginate(10);
        return view('maestro.sucursales.index', compact('sucursales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('sucursales.index');
        return view('maestro.sucursales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('sucursales.index');
        $validated = $request->validate([
            'codigo' => 'required|string|unique:sucursales,codigo',
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string|max:200',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'principal' => 'boolean',
        ]);

        if ($request->has('principal') && $request->principal) {
            Sucursal::where('id', '>', 0)->update(['principal' => false]);
        }

        Sucursal::create($validated);

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal creada correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sucursal $sucursale)
    {
        $this->authorize('sucursales.index');
        return view('maestro.sucursales.edit', ['sucursal' => $sucursale]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sucursal $sucursale)
    {
        $this->authorize('sucursales.index');
        $validated = $request->validate([
            'codigo' => 'required|string|unique:sucursales,codigo,' . $sucursale->id,
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string|max:200',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'principal' => 'boolean',
        ]);

        if ($request->has('principal') && $request->principal) {
            Sucursal::where('id', '!=', $sucursale->id)->update(['principal' => false]);
        }

        $sucursale->update($validated);

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sucursal $sucursale)
    {
        $this->authorize('sucursales.delete');
        if ($sucursale->principal) {
            return redirect()->route('sucursales.index')
                ->with('error', 'No se puede eliminar la sucursal principal.');
        }

        $sucursale->delete();

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal eliminada correctamente.');
    }
}
