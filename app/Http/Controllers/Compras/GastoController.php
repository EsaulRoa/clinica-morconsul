<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Gasto;

class GastoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('gastos.index');
        $gastos = Gasto::with(['categoriaGasto', 'sucursal'])->latest()->paginate(10);
        return view('compras.gastos.index', compact('gastos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('gastos.create');
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $categorias = \App\Models\CategoriaGasto::where('activo', true)->get();
        return view('compras.gastos.create', compact('sucursales', 'categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('gastos.create');
        $validated = $request->validate([
            'descripcion' => 'required|string|max:255',
            'numero_documento' => 'required|string|max:20',
            'categoria_gasto_id' => 'required|exists:categorias_gastos,id',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'sucursal_id' => 'required|exists:sucursales,id',
        ]);

        \App\Models\Gasto::create([
            'descripcion' => $validated['descripcion'],
            'numero_documento' => $validated['numero_documento'],
            'categoria_gasto_id' => $validated['categoria_gasto_id'],
            'fecha' => $validated['fecha'],
            'monto' => $validated['monto'],
            'metodo_pago' => $validated['metodo_pago'],
            'sucursal_id' => $validated['sucursal_id'],
            'observaciones' => $request->observaciones,
            'usuario_id' => auth()->id(),
        ]);

        return redirect()->route('gastos.index')->with('success', 'Gasto registrado correctamente.');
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
    public function edit(\App\Models\Gasto $gasto)
    {
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $categorias = \App\Models\CategoriaGasto::all();
        return view('compras.gastos.edit', compact('gasto', 'sucursales', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Gasto $gasto)
    {
        $validated = $request->validate([
            'descripcion' => 'required|string|max:255',
            'numero_documento' => 'required|string|max:20',
            'categoria_gasto_id' => 'required|exists:categorias_gastos,id',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'sucursal_id' => 'required|exists:sucursales,id',
        ]);

        $gasto->update([
            'descripcion' => $validated['descripcion'],
            'numero_documento' => $validated['numero_documento'],
            'categoria_gasto_id' => $validated['categoria_gasto_id'],
            'fecha' => $validated['fecha'],
            'monto' => $validated['monto'],
            'metodo_pago' => $validated['metodo_pago'],
            'sucursal_id' => $validated['sucursal_id'],
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('gastos.index')->with('success', 'Gasto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Gasto $gasto)
    {
        $gasto->delete();
        return redirect()->route('gastos.index')->with('success', 'Gasto eliminado.');
    }
}
