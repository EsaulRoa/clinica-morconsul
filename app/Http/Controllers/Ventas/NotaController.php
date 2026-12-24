<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotaCredito;
use App\Models\NotaDebito;
use App\Models\Venta;
use App\Models\Persona;
use App\Models\Sucursal;
use Illuminate\Support\Facades\DB;

class NotaController extends Controller
{
    public function index()
    {
        $notas_credito = NotaCredito::with(['cliente', 'venta'])->orderBy('created_at', 'desc')->paginate(10, ['*'], 'page_nc');
        $notas_debito = NotaDebito::with(['cliente', 'venta'])->orderBy('created_at', 'desc')->paginate(10, ['*'], 'page_nd');
        
        return view('ventas.notas.index', compact('notas_credito', 'notas_debito'));
    }

    public function create(Request $request)
    {
        $tipo = $request->tipo ?? 'CREDITO';
        $venta = null;
        if ($request->venta_id) {
            $venta = Venta::with('cliente')->findOrFail($request->venta_id);
        }

        $clientes = Persona::where('tipo', 'USUARIO')->orWhere('tipo', 'PACIENTE')->get();
        $sucursales = Sucursal::all();

        return view('ventas.notas.create', compact('tipo', 'venta', 'clientes', 'sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:CREDITO,DEBITO',
            'venta_id' => 'required|exists:ventas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_emision' => 'required|date',
            'motivo' => 'required|string',
            'total' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $venta = Venta::findOrFail($request->venta_id);

            if ($request->tipo == 'CREDITO') {
                NotaCredito::create([
                    'venta_id' => $venta->id,
                    'persona_id' => $venta->persona_id,
                    'sucursal_id' => $request->sucursal_id,
                    'serie' => 'NC01',
                    'numero' => str_pad(NotaCredito::count() + 1, 8, '0', STR_PAD_LEFT),
                    'fecha_emision' => $request->fecha_emision,
                    'motivo' => $request->motivo,
                    'total' => $request->total,
                    'igv' => $request->total * 0.18,
                    'estado' => 'EMITIDA',
                ]);
                // Lógica adicional: Anular o reducir deuda si es necesario
            } else {
                NotaDebito::create([
                    'venta_id' => $venta->id,
                    'persona_id' => $venta->persona_id,
                    'sucursal_id' => $request->sucursal_id,
                    'serie' => 'ND01',
                    'numero' => str_pad(NotaDebito::count() + 1, 8, '0', STR_PAD_LEFT),
                    'fecha_emision' => $request->fecha_emision,
                    'motivo' => $request->motivo,
                    'total' => $request->total,
                    'igv' => $request->total * 0.18,
                    'estado' => 'EMITIDA',
                ]);
            }

            DB::commit();
            return redirect()->route('notas.index')->with('success', 'Nota emitida correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al emitir nota: ' . $e->getMessage());
        }
    }
}
