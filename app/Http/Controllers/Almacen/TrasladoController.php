<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrasladoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('admin-only');
        $traslados = \App\Models\TrasladoAlmacen::with(['almacenOrigen', 'almacenDestino', 'usuario'])->paginate(10);
        return view('almacen.traslados.index', compact('traslados'));
    }

    public function create()
    {
        $this->authorize('admin-only');
        $almacenes = \App\Models\Almacen::where('activo', true)->get();
        $articulos = \App\Models\Articulo::where('activo', true)->get();
        return view('almacen.traslados.create', compact('almacenes', 'articulos'));
    }

    public function store(Request $request)
    {
        $this->authorize('admin-only');
        $request->validate([
            'almacen_origen_id' => 'required|exists:almacenes,id',
            'almacen_destino_id' => 'required|exists:almacenes,id|different:almacen_origen_id',
            'fecha_traslado' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request) {
            $traslado = \App\Models\TrasladoAlmacen::create([
                'numero_traslado' => 'TR-' . str_pad(\App\Models\TrasladoAlmacen::count() + 1, 6, '0', STR_PAD_LEFT),
                'almacen_origen_id' => $request->almacen_origen_id,
                'almacen_destino_id' => $request->almacen_destino_id,
                'fecha_traslado' => $request->fecha_traslado,
                'estado' => 'Completado',
                'observaciones' => $request->observaciones,
                'usuario_id' => \Auth::id(),
            ]);

            foreach ($request->items as $item) {
                $traslado->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => 0, // Should ideally fetch from stock or purchase
                    'costo_total' => 0,
                ]);

                // Update Stocks
                $stockOrigen = \App\Models\Stock::where('articulo_id', $item['articulo_id'])
                    ->where('almacen_id', $request->almacen_origen_id)
                    ->first();
                
                if ($stockOrigen) {
                    $stockOrigen->decrement('stock_actual', $item['cantidad']);
                }

                $stockDestino = \App\Models\Stock::firstOrCreate(
                    ['articulo_id' => $item['articulo_id'], 'almacen_id' => $request->almacen_destino_id],
                    ['stock_actual' => 0]
                );
                $stockDestino->increment('stock_actual', $item['cantidad']);
            }
        });

        return redirect()->route('traslados.index')->with('success', 'Traslado realizado correctamente.');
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
