<?php

namespace App\Http\Controllers\Creditos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuentaPorPagar;
use App\Models\AmortizacionCompra;
use App\Models\Caja;
use App\Models\MovimientoCaja;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CuentaPagarController extends Controller
{
    public function index()
    {
        $this->authorize('cuentas-pagar.index');
        $cuentas = CuentaPorPagar::with(['proveedor', 'compra'])->orderBy('id', 'desc')->paginate(10);
        return view('creditos.cuentas_pagar.index', compact('cuentas'));
    }

    public function show($id)
    {
        $this->authorize('cuentas-pagar.show');
        $cuenta = CuentaPorPagar::with(['proveedor', 'compra', 'amortizaciones'])->findOrFail($id);
        $cajas = Caja::where('estado', 'ABIERTA')->get();
        return view('creditos.cuentas_pagar.show', compact('cuenta', 'cajas'));
    }

    public function amortizar(Request $request, $id)
    {
        $this->authorize('cuentas-pagar.pagar');
        $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'caja_id' => 'required|exists:cajas,id',
            'metodo_pago' => 'required'
        ]);

        $cuenta = CuentaPorPagar::findOrFail($id);

        if ($request->monto > $cuenta->saldo_actual) {
            return back()->with('error', 'El monto excede el saldo actual.');
        }

        try {
            DB::beginTransaction();

            // 1. Crear Amortización
            AmortizacionCompra::create([
                'cuenta_por_pagar_id' => $cuenta->id,
                'numero_cuota' => $cuenta->amortizaciones()->count() + 1,
                'fecha_vencimiento' => now(), // Generic for manual payment
                'monto_cuota' => $request->monto,
                'capital' => $request->monto,
                'interes' => 0,
                'fecha_pago' => now(),
                'monto_pagado' => $request->monto,
                'estado' => 'PAGADA',
                'observaciones' => $request->observaciones
            ]);

            // 2. Actualizar Saldo Cuenta
            $cuenta->saldo_actual -= $request->monto;
            if ($cuenta->saldo_actual <= 0) {
                $cuenta->estado = 'PAGADA';
            }
            $cuenta->save();

            // 3. Registrar Salida de Caja
            MovimientoCaja::create([
                'caja_id' => $request->caja_id,
                'tipo' => 'Egreso',
                'monto' => $request->monto,
                'moneda' => 'PEN',
                'descripcion' => 'Pago a Proveedor - Cuenta #' . $cuenta->id,
                'metodo_pago' => $request->metodo_pago,
                'usuario_id' => Auth::id()
            ]);

            $caja = Caja::find($request->caja_id);
            $caja->saldo_actual -= $request->monto;
            $caja->save();

            DB::commit();
            return redirect()->route('cuentas-pagar.show', $cuenta->id)->with('success', 'Pago registrado correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el pago: ' . $e->getMessage());
        }
    }
}
