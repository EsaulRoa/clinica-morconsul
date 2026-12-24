<?php

namespace App\Http\Controllers\Creditos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuentaPorCobrar;
use App\Models\AmortizacionVenta;
use App\Models\Caja;
use App\Models\MovimientoCaja;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CuentaCobrarController extends Controller
{
    public function index()
    {
        $cuentas = CuentaPorCobrar::with(['cliente', 'venta'])->orderBy('id', 'desc')->paginate(10);
        return view('creditos.cuentas_cobrar.index', compact('cuentas'));
    }

    public function show($id)
    {
        $cuenta = CuentaPorCobrar::with(['cliente', 'venta', 'amortizaciones'])->findOrFail($id);
        $cajas = Caja::where('estado', 'ABIERTA')->get();
        return view('creditos.cuentas_cobrar.show', compact('cuenta', 'cajas'));
    }

    public function amortizar(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'caja_id' => 'required|exists:cajas,id',
            'metodo_pago' => 'required'
        ]);

        $cuenta = CuentaPorCobrar::findOrFail($id);

        if ($request->monto > $cuenta->saldo_actual) {
            return back()->with('error', 'El monto excede el saldo actual.');
        }

        try {
            DB::beginTransaction();

            // 1. Crear Amortización
            AmortizacionVenta::create([
                'cuenta_por_cobrar_id' => $cuenta->id,
                'numero_cuota' => $cuenta->amortizaciones()->count() + 1,
                'fecha_vencimiento' => now(),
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

            // 3. Registrar Ingreso de Caja
            MovimientoCaja::create([
                'caja_id' => $request->caja_id,
                'tipo' => 'Ingreso',
                'monto' => $request->monto,
                'moneda' => 'PEN',
                'descripcion' => 'Cobro a Cliente - Cuenta #' . $cuenta->id,
                'metodo_pago' => $request->metodo_pago,
                'usuario_id' => Auth::id()
            ]);

            $caja = Caja::find($request->caja_id);
            $caja->saldo_actual += $request->monto;
            $caja->save();

            DB::commit();
            return redirect()->route('cuentas-cobrar.show', $cuenta->id)->with('success', 'Cobro registrado correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el cobro: ' . $e->getMessage());
        }
    }
}
