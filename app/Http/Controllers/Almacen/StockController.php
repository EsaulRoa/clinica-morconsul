<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('kardex.index');
        $stocks = \App\Models\Stock::with(['articulo', 'almacen'])->paginate(10);
        return view('almacen.stocks.index', compact('stocks'));
    }

    public function create()
    {
        $this->authorize('kardex.create');
        $articulos = \App\Models\Articulo::where('activo', true)->get();
        $almacenes = \App\Models\Almacen::where('activo', true)->get();
        return view('almacen.stocks.create', compact('articulos', 'almacenes'));
    }

    public function store(Request $request)
    {
        $this->authorize('kardex.create');
        $request->validate([
            'articulo_id' => 'required|exists:articulos,id',
            'almacen_id' => 'required|exists:almacenes,id',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'nullable|numeric|min:0',
            'stock_maximo' => 'nullable|numeric|min:0',
        ]);

        \App\Models\Stock::updateOrCreate(
            ['articulo_id' => $request->articulo_id, 'almacen_id' => $request->almacen_id],
            $request->all()
        );

        return redirect()->route('stocks.index')->with('success', 'Stock actualizado correctamente.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
