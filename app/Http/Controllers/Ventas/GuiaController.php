<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GuiaRemision;
use App\Models\GuiaRemisionDetalle;
use App\Models\Venta;
use App\Models\Persona;
use App\Models\Sucursal;
use App\Models\Articulo;
use Illuminate\Support\Facades\DB;

class GuiaController extends Controller
{
    public function index()
    {
        $guias = GuiaRemision::with(['cliente', 'venta'])->paginate(10);
        return view('ventas.guias.index', compact('guias'));
    }

    public function create(Request $request)
    {
        $venta = null;
        if ($request->venta_id) {
            $venta = Venta::with('detalles.articulo')->findOrFail($request->venta_id);
        }

        $clientes = Persona::where('tipo', 'USUARIO')->orWhere('tipo', 'PACIENTE')->get();
        $transportistas = Persona::where('tipo', 'PROVEEDOR')->get(); // O crear tipo transportista
        $sucursales = Sucursal::all();

        return view('ventas.guias.create', compact('venta', 'clientes', 'transportistas', 'sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venta_id' => 'nullable|exists:ventas,id',
            'cliente_id' => 'required|exists:personas,id',
            'sucursal_origen_id' => 'required|exists:sucursales,id',
            'sucursal_destino_id' => 'required|exists:sucursales,id',
            'transportista_id' => 'required|exists:personas,id',
            'fecha_emision' => 'required|date',
            'items' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            $guia = GuiaRemision::create([
                'venta_id' => $request->venta_id,
                'cliente_id' => $request->cliente_id,
                'sucursal_origen_id' => $request->sucursal_origen_id,
                'sucursal_destino_id' => $request->sucursal_destino_id,
                'transportista_id' => $request->transportista_id,
                'serie' => 'G001', // Simplificado
                'numero' => str_pad(GuiaRemision::count() + 1, 8, '0', STR_PAD_LEFT),
                'fecha_emision' => $request->fecha_emision,
                'motivo_traslado' => $request->motivo_traslado ?? 'VENTA',
                'estado' => 'EMITIDA',
            ]);

            foreach ($request->items as $item) {
                GuiaRemisionDetalle::create([
                    'guia_remision_id' => $guia->id,
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                ]);
            }

            DB::commit();
            return redirect()->route('guias.index')->with('success', 'Guía de Remisión creada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear guía: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $guia = GuiaRemision::with(['detalles.articulo', 'cliente', 'transportista', 'sucursalOrigen', 'sucursalDestino'])->findOrFail($id);
        return view('ventas.guias.show', compact('guia'));
    }
}
