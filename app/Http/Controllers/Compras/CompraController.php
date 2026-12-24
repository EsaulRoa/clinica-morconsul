<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Compra;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compras = Compra::with(['proveedor', 'sucursal'])->latest()->paginate(10);
        return view('compras.facturas.index', compact('compras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = \App\Models\Persona::where('tipo', 'PROVEEDOR')->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $articulos = \App\Models\Articulo::all();
        
        return view('compras.facturas.create', compact('proveedores', 'sucursales', 'articulos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_comprobante' => 'required|string',
            'proveedor_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_emision' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_emision',
            'tipo_pago' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request, $validated) {
            // Generar serie y número automáticamente basado en la sucursal
            $serie = 'F001';
            $ultimaCompra = \App\Models\Compra::where('serie', $serie)
                ->where('sucursal_id', $validated['sucursal_id'])
                ->orderBy('numero', 'desc')
                ->first();
            
            $numero = $ultimaCompra ? str_pad((int)$ultimaCompra->numero + 1, 8, '0', STR_PAD_LEFT) : '00000001';
            $subtotal = 0;
            $igv = 0;
            
            foreach ($request->items as $item) {
                $subtotal += $item['cantidad'] * $item['precio_unitario'];
            }
            $igv = $subtotal * 0.18;
            $total = $subtotal + $igv;

            // Obtener almacén principal de la sucursal
            $almacen = \App\Models\Almacen::where('sucursal_id', $validated['sucursal_id'])
                ->where('principal', true)
                ->first();
            
            if (!$almacen) {
                throw new \Exception('No se encontró un almacén principal para la sucursal seleccionada.');
            }

            $compra = \App\Models\Compra::create([
                'serie' => $serie,
                'numero' => $numero,
                'numero_comprobante' => $serie . '-' . $numero,
                'proveedor_id' => $validated['proveedor_id'],
                'sucursal_id' => $validated['sucursal_id'],
                'almacen_id' => $almacen->id,
                'fecha_emision' => $validated['fecha_emision'],
                'fecha_vencimiento' => $validated['fecha_vencimiento'],
                'tipo_comprobante' => $validated['tipo_comprobante'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
                'estado' => 'PAGADA',
                'tipo_pago' => $validated['tipo_pago'],
            ]);

            foreach ($request->items as $item) {
                $item_subtotal = $item['cantidad'] * $item['precio_unitario'];
                $item_igv = $item_subtotal * 0.18;
                
                $compra->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item_subtotal,
                    'igv' => $item_igv,
                    'total' => $item_subtotal + $item_igv,
                ]);
                
                // Actualizar Stock (Ingreso)
                $almacen = \App\Models\Almacen::where('sucursal_id', $validated['sucursal_id'])
                    ->where('principal', true)
                    ->first();
                
                if ($almacen) {
                    $stock = \App\Models\Stock::firstOrCreate(
                        [
                            'articulo_id' => $item['articulo_id'],
                            'almacen_id' => $almacen->id
                        ],
                        [
                            'stock_actual' => 0,
                            'stock_minimo' => 0,
                            'stock_maximo' => 0,
                            'costo_promedio' => 0,
                            'valor_total' => 0
                        ]
                    );
                    
                    // Calcular nuevo costo promedio
                    $cantidad_anterior = $stock->stock_actual;
                    $costo_anterior = $stock->costo_promedio;
                    $cantidad_nueva = $item['cantidad'];
                    $costo_nuevo = $item['precio_unitario'];
                    
                    $stock->stock_actual += $cantidad_nueva;
                    $stock->costo_promedio = (($cantidad_anterior * $costo_anterior) + ($cantidad_nueva * $costo_nuevo)) / $stock->stock_actual;
                    $stock->valor_total = $stock->stock_actual * $stock->costo_promedio;
                    $stock->save();
                    
                    // Registrar Kardex
                    \App\Models\Kardex::create([
                        'articulo_id' => $item['articulo_id'],
                        'almacen_id' => $almacen->id,
                        'fecha' => $validated['fecha_emision'],
                        'documento_tipo' => $validated['tipo_comprobante'],
                        'documento_serie' => $serie,
                        'documento_numero' => $numero,
                        'descripcion' => 'COMPRA ' . $serie . '-' . $numero,
                        'entrada_cantidad' => $cantidad_nueva,
                        'entrada_costo_unitario' => $costo_nuevo,
                        'entrada_total' => $item_subtotal + $item_igv,
                        'salida_cantidad' => 0,
                        'salida_costo_unitario' => 0,
                        'salida_total' => 0,
                        'saldo_cantidad' => $stock->stock_actual,
                        'saldo_costo_unitario' => $stock->costo_promedio,
                        'saldo_total' => $stock->valor_total,
                        'usuario_id' => auth()->id()
                    ]);
                }
            }
        });

        return redirect()->route('compras.index')->with('success', 'Compra registrada correctamente.');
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
    public function edit(\App\Models\Compra $compra)
    {
        $this->authorize('compras.edit');
        $proveedores = \App\Models\Persona::where('tipo', 'PROVEEDOR')->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $articulos = \App\Models\Articulo::all();
        $compra->load('detalles');
        return view('compras.facturas.edit', compact('compra', 'proveedores', 'sucursales', 'articulos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Compra $compra)
    {
        $this->authorize('compras.edit');
        $validated = $request->validate([
            'tipo_comprobante' => 'required|string',
            'serie' => 'required|string|max:4',
            'numero' => 'required|string|max:8',
            'proveedor_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_emision' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_emision',
            'tipo_pago' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request, $validated, $compra) {
            $subtotal = 0;
            $igv = 0;
            
            $compra->detalles()->delete();

            foreach ($request->items as $item) {
                $item_subtotal = $item['cantidad'] * $item['precio_unitario'];
                $item_igv = $item_subtotal * 0.18;
                
                $compra->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item_subtotal,
                    'igv' => $item_igv,
                    'total' => $item_subtotal + $item_igv,
                ]);
                $subtotal += $item_subtotal;
            }
            
            $igv = $subtotal * 0.18;

            $compra->update([
                'serie' => $validated['serie'],
                'numero' => $validated['numero'],
                'numero_comprobante' => $validated['serie'] . '-' . $validated['numero'],
                'proveedor_id' => $validated['proveedor_id'],
                'sucursal_id' => $validated['sucursal_id'],
                'fecha_emision' => $validated['fecha_emision'],
                'fecha_vencimiento' => $validated['fecha_vencimiento'],
                'tipo_comprobante' => $validated['tipo_comprobante'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'tipo_pago' => $validated['tipo_pago'],
            ]);
        });

        return redirect()->route('compras.index')->with('success', 'Compra actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Compra $compra)
    {
        $this->authorize('compras.destroy');
        $compra->delete();
        return redirect()->route('compras.index')->with('success', 'Compra eliminada.');
    }

    /**
     * Generate PDF for compra.
     */
    public function downloadPdf(\App\Models\Compra $compra)
    {
        $this->authorize('compras.pdf');
        $compra->load(['proveedor', 'sucursal', 'detalles.articulo']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('compras.facturas.pdf', ['compra' => $compra]);
        
        return $pdf->download('compra-' . $compra->numero_comprobante . '.pdf');
    }
}
