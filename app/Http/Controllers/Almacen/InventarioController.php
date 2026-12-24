<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('inventario-fisico.index');
        $inventarios = \App\Models\InventarioFisico::with(['almacen', 'usuario'])->paginate(10);
        return view('almacen.inventarios.index', compact('inventarios'));
    }

    public function create()
    {
        $this->authorize('inventario-fisico.create');
        $almacenes = \App\Models\Almacen::where('activo', true)->get();
        return view('almacen.inventarios.create', compact('almacenes'));
    }

    public function store(Request $request)
    {
        $this->authorize('inventario-fisico.create');
        $request->validate([
            'almacen_id' => 'required|exists:almacenes,id',
            'fecha_inventario' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.stock_fisico' => 'required|numeric|min:0',
        ]);

        \DB::transaction(function () use ($request) {
            $inventario = \App\Models\InventarioFisico::create([
                'numero_inventario' => 'INV-' . str_pad(\App\Models\InventarioFisico::count() + 1, 6, '0', STR_PAD_LEFT),
                'almacen_id' => $request->almacen_id,
                'fecha_inventario' => $request->fecha_inventario,
                'estado' => 'Cerrado',
                'observaciones' => $request->observaciones,
                'usuario_id' => \Auth::id(),
            ]);

            foreach ($request->items as $item) {
                $stock = \App\Models\Stock::where('articulo_id', $item['articulo_id'])
                    ->where('almacen_id', $request->almacen_id)
                    ->first();

                $stockSistema = $stock ? $stock->stock_actual : 0;

                $inventario->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'stock_sistema' => $stockSistema,
                    'stock_fisico' => $item['stock_fisico'],
                    'diferencia' => $item['stock_fisico'] - $stockSistema,
                    'observaciones' => $item['observaciones'] ?? null,
                ]);

                // Update Stock to match Physical
                if ($stock) {
                    $stock->update(['stock_actual' => $item['stock_fisico']]);
                } else {
                    \App\Models\Stock::create([
                        'articulo_id' => $item['articulo_id'],
                        'almacen_id' => $request->almacen_id,
                        'stock_actual' => $item['stock_fisico'],
                    ]);
                }
            }
        });

        return redirect()->route('inventarios.index')->with('success', 'Inventario realizado correctamente.');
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
