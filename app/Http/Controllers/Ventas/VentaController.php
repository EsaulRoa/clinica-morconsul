<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Articulo;
use App\Models\Persona;
use App\Models\Sucursal;
use App\Models\Caja;
use App\Models\Stock;
use App\Models\Kardex;
use App\Models\CuentaPorCobrar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VentaController extends Controller
{
    public function index()
    {
        $this->authorize('ventas.index');
        $ventas = Venta::with(['cliente', 'sucursal', 'usuario'])->orderBy('id', 'desc')->paginate(10);
        return view('ventas.ventas.index', compact('ventas'));
    }

    public function searchClientes(Request $request)
    {
        // Permitimos la búsqueda si tiene acceso a ventas o citas
        if (!auth()->user()->hasPermission('ventas.index') && !auth()->user()->hasPermission('citas.index')) {
            abort(403);
        }

        $term = $request->get('q');
        $clientes = Persona::where(function($query) use ($term) {
                $query->where('nombres', 'like', "%$term%")
                    ->orWhere('apellidos', 'like', "%$term%")
                    ->orWhere('documento_numero', 'like', "%$term%");
            })
            ->whereIn('tipo', ['USUARIO', 'PACIENTE', 'CLIENTE'])
            ->limit(10)
            ->get(['id', 'nombres', 'apellidos', 'documento_numero']);

        return response()->json($clientes);
    }

    public function create()
    {
        $this->authorize('ventas.create');
        $user = auth()->user();

        // Cargamos artículos con su categoría y stock actual (excluyendo la categoría CONSULTAS)
        $articulos = Articulo::with(['categoria', 'anaquel', 'stocks' => function($query) {
            // Obtenemos el stock de la sucursal principal o la primera disponible
            $query->where('almacen_id', function($q) {
                $q->select('id')->from('almacenes')->where('principal', true)->limit(1);
            });
        }])->where('activo', true)
        ->where(function($q) {
            $q->whereHas('categoria', function($query) {
                $query->where('nombre', '!=', 'CONSULTAS');
            })->orWhereNull('categoria_id');
        })
        ->get();

        $sucursales = Sucursal::where('activo', true)->get();
        
        // Filtrar cajas por la sucursal del usuario si tiene una asignada
        $cajas = Caja::where('estado', 'ABIERTA')
            ->when($user->sucursal_id, function($query) use ($user) {
                return $query->where('sucursal_id', $user->sucursal_id);
            })
            ->get();

        $categorias = \App\Models\Categoria::where('activo', true)->where('nombre', '!=', 'CONSULTAS')->get();
        
        return view('ventas.ventas.create', compact('articulos', 'sucursales', 'cajas', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'caja_id' => 'required|exists:cajas,id',
            'tipo_documento' => 'required',
            'forma_pago' => 'required',
            'metodo_pago' => 'required|string',
            'articulos' => 'required|array|min:1',
            'articulos.*.id' => 'required|exists:articulos,id',
            'articulos.*.cantidad' => 'required|numeric|min:0.1',
            'articulos.*.precio' => 'required|numeric|min:0',
        ]);

        // Verificar si la caja está abierta
        $caja = Caja::where('id', $request->caja_id)
                    ->where('estado', 'ABIERTA')
                    ->first();

        if (!$caja) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'La caja seleccionada no está abierta o no existe.'], 400);
            }
            return back()->with('error', 'La caja seleccionada no está abierta o no existe.')->withInput();
        }

        try {
            DB::beginTransaction();

            // 1. Agrupar artículos por tipo
            $itemsServicios = [];
            $itemsProductos = [];
            
            foreach ($request->articulos as $item) {
                $art = Articulo::find($item['id']);
                if ($art->tipo === 'SERVICIO') {
                    $itemsServicios[] = $item;
                } else {
                    $itemsProductos[] = $item;
                }
            }

            $ventasRealizadas = [];
            $totalGeneralVenta = 0;
            $updated_stocks = [];

            // Procesar en un array para evitar repetir código
            $gruposAProcesar = [];
            if (count($itemsServicios) > 0) $gruposAProcesar[] = ['tipo' => 'SERVICIO', 'items' => $itemsServicios, 'serie' => 'S001'];
            if (count($itemsProductos) > 0) $gruposAProcesar[] = ['tipo' => 'PRODUCTO', 'items' => $itemsProductos, 'serie' => 'V001'];

            foreach ($gruposAProcesar as $grupo) {
                $totalGrupo = 0;
                foreach ($grupo['items'] as $item) {
                    $totalGrupo += $item['cantidad'] * $item['precio'];
                }
                $totalGrupo = round($totalGrupo, 2);
                $totalGeneralVenta += $totalGrupo;

                // 2. Crear Venta por cada grupo
                $venta = new Venta();
                $venta->serie = $grupo['serie'];
                $ultimoNumero = Venta::where('serie', $venta->serie)->max('numero') ?? 0;
                $venta->numero = str_pad((int)$ultimoNumero + 1, 8, '0', STR_PAD_LEFT);
                
                $venta->cliente_id = $request->cliente_id;
                $venta->paciente_id = $request->paciente_id;
                $venta->sucursal_id = $request->sucursal_id;
                $venta->caja_id = $request->caja_id;
                $venta->fecha_emision = now()->toDateString();
                $venta->hora_emision = now()->toTimeString();
                $venta->tipo_documento = $request->tipo_documento;
                $venta->forma_pago = $request->forma_pago;
                $venta->metodo_pago = $request->metodo_pago; 
                $venta->referencia_pago = $request->referencia_pago;
                $venta->total = $totalGrupo;
                $venta->subtotal = round($totalGrupo / 1.18, 2);
                $venta->igv = round($totalGrupo - $venta->subtotal, 2);
                $venta->estado = 'COMPLETADA';
                $venta->usuario_id = Auth::id();
                $venta->save();

                $ventasRealizadas[] = [
                    'id' => $venta->id,
                    'serie_numero' => $venta->serie . '-' . $venta->numero,
                    'total' => $totalGrupo
                ];

                // 3. Crear Detalles y actualizar Stock/Kardex (Solo para PRODUCTOS)
                $almacen = \App\Models\Almacen::where('sucursal_id', $request->sucursal_id)->where('principal', true)->first();

                foreach ($grupo['items'] as $item) {
                    $articulo = Articulo::find($item['id']);
                    $detalle = new VentaDetalle();
                    $detalle->venta_id = $venta->id;
                    $detalle->articulo_id = $item['id'];
                    $detalle->cantidad = $item['cantidad'];
                    $detalle->precio_unitario = $item['precio'];
                    $detalle->total = round($item['cantidad'] * $item['precio'], 2);
                    $detalle->subtotal = round($detalle->total / 1.18, 2);
                    $detalle->igv = round($detalle->total - $detalle->subtotal, 2);
                    $detalle->save();

                    if ($grupo['tipo'] === 'PRODUCTO') {
                        $stock = Stock::where('articulo_id', $item['id'])->where('almacen_id', $almacen->id)->first();
                        if (!$stock || $stock->stock_actual < $item['cantidad']) {
                            throw new \Exception("Stock insuficiente para: " . $articulo->nombre);
                        }
                        $stock->stock_actual -= $item['cantidad'];
                        $stock->valor_total = round($stock->stock_actual * $stock->costo_promedio, 2);
                        $stock->save();

                        Kardex::create([
                            'articulo_id' => $item['id'], 'almacen_id' => $almacen->id, 'fecha' => now(),
                            'documento_tipo' => $venta->tipo_documento, 'documento_serie' => $venta->serie, 'documento_numero' => $venta->numero,
                            'descripcion' => 'VENTA ' . $venta->serie . '-' . $venta->numero,
                            'entrada_cantidad' => 0, 'entrada_costo_unitario' => 0, 'entrada_total' => 0,
                            'salida_cantidad' => $item['cantidad'], 'salida_costo_unitario' => $item['precio'], 'salida_total' => $detalle->total,
                            'saldo_cantidad' => $stock->stock_actual, 'saldo_costo_unitario' => $stock->costo_promedio, 'saldo_total' => $stock->valor_total,
                            'usuario_id' => Auth::id()
                        ]);

                        $updated_stocks[] = ['articulo_id' => $item['id'], 'stock_actual' => (float)$stock->stock_actual];
                    }
                }

                // 4. Movimiento de Caja (uno por cada comprobante para cuadre exacto)
                if ($request->forma_pago == 'CONTADO') {
                    \App\Models\MovimientoCaja::create([
                        'caja_id' => $request->caja_id, 'tipo' => 'Ingreso', 'monto' => $totalGrupo, 'moneda' => 'PEN',
                        'descripcion' => 'Venta ' . $venta->serie . '-' . $venta->numero,
                        'metodo_pago' => $request->metodo_pago, 'numero_operacion' => $request->referencia_pago, 'usuario_id' => Auth::id()
                    ]);
                    if ($request->metodo_pago == 'EFECTIVO') {
                        $caja->saldo_actual += $totalGrupo;
                        $caja->save();
                    }
                } else if ($request->forma_pago == 'CREDITO') {
                    \App\Models\CuentaPorCobrar::create([
                        'venta_id' => $venta->id,
                        'cliente_id' => $request->cliente_id,
                        'fecha_emision' => now()->toDateString(),
                        'fecha_vencimiento' => now()->addDays(30)->toDateString(), // Por defecto 30 días
                        'monto_original' => $totalGrupo,
                        'saldo_actual' => $totalGrupo,
                        'estado' => 'PENDIENTE',
                    ]);
                }
            }

            // --- VINCULACIÓN CON CITAS MÉDICAS (Solo si se procesó servicios) ---
            if (count($itemsServicios) > 0 && $request->has('cita_id') && !empty($request->cita_id)) {
                $cita = \App\Models\Cita::find($request->cita_id);
                if ($cita) {
                    $cita->update(['estado' => 'CONFIRMADA', 'payment_status' => 'PAGADO']);
                }
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => count($ventasRealizadas) > 1 ? 'Se han generado 2 comprobantes por separado.' : 'Venta registrada correctamente.',
                    'ventas' => $ventasRealizadas,
                    'vuelto' => round($request->monto_recibido - $totalGeneralVenta, 2),
                    'updated_stocks' => $updated_stocks
                ]);
            }

            return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
            }
            return back()->with('error', 'Error al registrar la venta: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Generate PDF for venta.
     */
    public function downloadPdf(Venta $venta)
    {
        $venta->load(['cliente', 'paciente', 'sucursal', 'detalles.articulo', 'usuario']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('ventas.ventas.pdf', ['venta' => $venta]);
        
        return $pdf->download('venta-' . $venta->serie . '-' . $venta->numero . '.pdf');
    }

    public function show(Venta $venta)
    {
        $this->authorize('ventas.index');
        $venta->load(['cliente', 'paciente', 'sucursal', 'detalles.articulo', 'usuario']);
        return view('ventas.ventas.show', compact('venta'));
    }
}
