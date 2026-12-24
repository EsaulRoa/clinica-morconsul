<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrdenCompra;

class OrdenCompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordenes = OrdenCompra::with(['proveedor', 'sucursal'])->latest()->paginate(10);
        return view('compras.ordenes.index', compact('ordenes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = \App\Models\Persona::where('tipo', 'PROVEEDOR')->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $articulos = \App\Models\Articulo::all();
        return view('compras.ordenes.create', compact('proveedores', 'sucursales', 'articulos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'proveedor_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_emision' => 'required|date',
            'fecha_entrega_estimada' => 'required|date|after_or_equal:fecha_emision',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request, $validated) {
            $subtotal = 0;
            $igv = 0;
            $items_data = [];

            foreach ($request->items as $item) {
                $item_subtotal = $item['cantidad'] * $item['precio_unitario'];
                $item_igv = $item_subtotal * 0.18;
                $item_total = $item_subtotal + $item_igv;

                $subtotal += $item_subtotal;
                $igv += $item_igv;

                $items_data[] = [
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item_subtotal,
                    'igv' => $item_igv,
                    'total' => $item_total,
                ];
            }

            $orden = \App\Models\OrdenCompra::create([
                'numero_orden' => 'OC-' . time(), // Simple unique generation
                'proveedor_id' => $validated['proveedor_id'],
                'sucursal_id' => $validated['sucursal_id'],
                'fecha_emision' => $validated['fecha_emision'],
                'fecha_entrega_estimada' => $validated['fecha_entrega_estimada'],
                'estado' => 'PENDIENTE',
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $request->observaciones,
                'usuario_id' => auth()->id(),
            ]);

            foreach ($items_data as $item_data) {
                $orden->detalles()->create($item_data);
            }
        });

        return redirect()->route('ordenes-compra.index')->with('success', 'Órden de compra registrada correctamente.');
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
    public function edit(\App\Models\OrdenCompra $ordenes_compra)
    {
        $this->authorize('ordenes-compra.edit');
        $proveedores = \App\Models\Persona::where('tipo', 'PROVEEDOR')->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $articulos = \App\Models\Articulo::all();
        $ordenes_compra->load('detalles');
        $ordenCompra = $ordenes_compra; // Alias for view compatibility
        return view('compras.ordenes.edit', compact('ordenCompra', 'proveedores', 'sucursales', 'articulos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\OrdenCompra $ordenes_compra)
    {
        $this->authorize('ordenes-compra.edit');
        $validated = $request->validate([
            'proveedor_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_emision' => 'required|date',
            'fecha_entrega_estimada' => 'required|date|after_or_equal:fecha_emision',
            'estado' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request, $validated, $ordenes_compra) {
            $subtotal = 0;
            $igv = 0;
            
            // Delete old details and recreate
            $ordenes_compra->detalles()->delete();

            foreach ($request->items as $item) {
                $item_subtotal = $item['cantidad'] * $item['precio_unitario'];
                $item_igv = $item_subtotal * 0.18;
                $item_total = $item_subtotal + $item_igv;

                $subtotal += $item_subtotal;
                $igv += $item_igv;

                $ordenes_compra->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item_subtotal,
                    'igv' => $item_igv,
                    'total' => $item_total,
                ]);
            }

            $ordenes_compra->update([
                'proveedor_id' => $validated['proveedor_id'],
                'sucursal_id' => $validated['sucursal_id'],
                'fecha_emision' => $validated['fecha_emision'],
                'fecha_entrega_estimada' => $validated['fecha_entrega_estimada'],
                'estado' => $validated['estado'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $request->observaciones,
            ]);
        });

        return redirect()->route('ordenes-compra.index')->with('success', 'Órden de compra actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\OrdenCompra $ordenes_compra)
    {
        $this->authorize('ordenes-compra.destroy');
        $ordenes_compra->delete();
        return redirect()->route('ordenes-compra.index')->with('success', 'Órden de compra eliminada.');
    }

    /**
     * Generate PDF for orden de compra.
     */
    public function downloadPdf(\App\Models\OrdenCompra $ordenes_compra)
    {
        $this->authorize('ordenes-compra.pdf');
        $ordenes_compra->load(['proveedor', 'sucursal', 'detalles.articulo']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('compras.ordenes.pdf', ['orden' => $ordenes_compra]);
        
        return $pdf->download('orden-compra-' . $ordenes_compra->numero_orden . '.pdf');
    }
}
