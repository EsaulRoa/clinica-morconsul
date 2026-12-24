<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CuentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuentas = \App\Models\CuentaBancaria::with(['banco', 'sucursal'])->paginate(10);
        return view('caja.cuentas.index', compact('cuentas'));
    }

    public function create()
    {
        $bancos = \App\Models\Banco::where('activo', true)->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        return view('caja.cuentas.create', compact('bancos', 'sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'banco_id' => 'required|exists:bancos,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'numero_cuenta' => 'required|string|max:50',
            'moneda' => 'required|in:PEN,USD',
            'saldo_actual' => 'required|numeric',
        ]);

        \App\Models\CuentaBancaria::create($request->all());

        return redirect()->route('cuentas.index')->with('success', 'Cuenta bancaria creada correctamente.');
    }

    public function edit(\App\Models\CuentaBancaria $cuenta)
    {
        $bancos = \App\Models\Banco::where('activo', true)->get();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        return view('caja.cuentas.edit', compact('cuenta', 'bancos', 'sucursales'));
    }

    public function update(Request $request, \App\Models\CuentaBancaria $cuenta)
    {
        $request->validate([
            'banco_id' => 'required|exists:bancos,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'numero_cuenta' => 'required|string|max:50',
            'moneda' => 'required|in:PEN,USD',
            'saldo_actual' => 'required|numeric',
        ]);

        $cuenta->update($request->all());

        return redirect()->route('cuentas.index')->with('success', 'Cuenta bancaria actualizada correctamente.');
    }

    public function destroy(\App\Models\CuentaBancaria $cuenta)
    {
        $this->authorize('cuentas-bancarias.destroy');
        $cuenta->delete();
        return redirect()->route('cuentas.index')->with('success', 'Cuenta bancaria eliminada correctamente.');
    }
}
