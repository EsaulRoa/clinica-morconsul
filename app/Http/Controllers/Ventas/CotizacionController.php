<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use App\Models\Persona;
use App\Models\Articulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    public function index()
    {
        $cotizaciones = Cotizacion::with('paciente')->orderBy('created_at', 'desc')->paginate(10);
        return view('ventas.cotizaciones.index', compact('cotizaciones'));
    }

    public function create()
    {
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        $articulos = Articulo::all();
        return view('ventas.cotizaciones.create', compact('pacientes', 'articulos'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $cotizacion = Cotizacion::create([
                'paciente_id' => $request->paciente_id,
                'usuario_id' => auth()->id(),
                'serie' => 'COT1',
                'numero' => Cotizacion::count() + 1,
                'fecha_emision' => date('Y-m-d'),
                'fecha_vencimiento' => date('Y-m-d', strtotime('+15 days')),
                'subtotal' => $request->total / 1.18,
                'igv' => $request->total - ($request->total / 1.18),
                'total' => $request->total,
                'estado' => 'PENDIENTE'
            ]);

            foreach ($request->items as $item) {
                CotizacionDetalle::create([
                    'cotizacion_id' => $cotizacion->id,
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'total' => $item['cantidad'] * $item['precio']
                ]);
            }
        });

        return redirect()->route('cotizaciones.index')->with('success', 'Cotización generada correctamente.');
    }

    public function show($id)
    {
        $cotizacion = Cotizacion::with(['paciente', 'detalles.articulo'])->findOrFail($id);
        return view('ventas.cotizaciones.show', compact('cotizacion'));
    }
}
