<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AjusteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('ajustes.index');
        $ajustes = \App\Models\AjusteInventario::with(['almacen', 'usuario'])->paginate(10);
        return view('almacen.ajustes.index', compact('ajustes'));
    }

    public function create()
    {
        $this->authorize('ajustes.create');
        $almacenes = \App\Models\Almacen::where('activo', true)->get();
        $articulos = \App\Models\Articulo::where('activo', true)->get();
        return view('almacen.ajustes.create', compact('almacenes', 'articulos'));
    }

    public function store(Request $request)
    {
        $this->authorize('ajustes.create');
        $request->validate([
            'almacen_id' => 'required|exists:almacenes,id',
            'fecha_ajuste' => 'required|date',
            'tipo_ajuste' => 'required|in:Ingreso,Egreso',
            'motivo' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request) {
            $ajuste = \App\Models\AjusteInventario::create([
                'numero_ajuste' => 'AJ-' . str_pad(\App\Models\AjusteInventario::count() + 1, 6, '0', STR_PAD_LEFT),
                'almacen_id' => $request->almacen_id,
                'fecha_ajuste' => $request->fecha_ajuste,
                'tipo_ajuste' => strtoupper($request->tipo_ajuste),
                'motivo' => $request->motivo,
                'estado' => 'APROBADO',
                'usuario_id' => \Auth::id(),
            ]);

            foreach ($request->items as $item) {
                $ajuste->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => 0,
                    'costo_total' => 0,
                ]);

                $stock = \App\Models\Stock::firstOrCreate(
                    ['articulo_id' => $item['articulo_id'], 'almacen_id' => $request->almacen_id],
                    ['stock_actual' => 0]
                );

                if ($request->tipo_ajuste == 'Ingreso') {
                    $stock->increment('stock_actual', $item['cantidad']);
                } else {
                    $stock->decrement('stock_actual', $item['cantidad']);
                }
            }
        });

        return redirect()->route('ajustes.index')->with('success', 'Ajuste realizado correctamente.');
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
