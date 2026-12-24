<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('movimientos-bancarios.index');
        $movimientos = \App\Models\MovimientoCaja::with(['caja', 'usuario'])->paginate(10);
        return view('caja.movimientos.index', compact('movimientos'));
    }

    public function create()
    {
        $user = auth()->user();
        $cajas = \App\Models\Caja::where('estado', 'ABIERTA')
            ->when($user->sucursal_id, function($query) use ($user) {
                return $query->where('sucursal_id', $user->sucursal_id);
            })
            ->get();
            
        if ($cajas->isEmpty()) {
            return redirect()->route('cajas.index')->with('warning', 'No hay cajas abiertas para registrar movimientos.');
        }
        return view('caja.movimientos.create', compact('cajas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'caja_id' => 'required|exists:cajas,id',
            'tipo' => 'required|in:Ingreso,Egreso',
            'descripcion' => 'required|string|max:255',
            'metodo_pago' => 'required|string',
            'monto' => 'required|numeric|min:0.01',
        ]);

        \DB::transaction(function () use ($request) {
            $movimiento = \App\Models\MovimientoCaja::create([
                'caja_id' => $request->caja_id,
                'tipo' => $request->tipo,
                'descripcion' => $request->descripcion,
                'metodo_pago' => $request->metodo_pago,
                'monto' => $request->monto,
                'moneda' => 'PEN', // Should fetch from caja
                'estado' => 'Completado',
                'usuario_id' => \Auth::id(),
            ]);

            $caja = \App\Models\Caja::find($request->caja_id);
            if ($request->tipo == 'Ingreso') {
                $caja->increment('saldo_actual', $request->monto);
            } else {
                $caja->decrement('saldo_actual', $request->monto);
            }
        });

        return redirect()->route('movimientos-caja.index')->with('success', 'Movimiento registrado correctamente.');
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
