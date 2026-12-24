<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('cajas.index');
        $cajas = \App\Models\Caja::with(['sucursal', 'responsable'])->paginate(10);
        return view('caja.cajas.index', compact('cajas'));
    }

    public function create()
    {
        $this->authorize('cajas.index');
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $usuarios = \App\Models\User::all();
        return view('caja.cajas.create', compact('sucursales', 'usuarios'));
    }

    public function store(Request $request)
    {
        $this->authorize('cajas.index');
        $request->validate([
            'nombre' => 'required|string|max:100',
            'sucursal_id' => 'required|exists:sucursales,id',
            'responsable_id' => 'required|exists:users,id',
            'moneda' => 'required|in:PEN,USD',
            'saldo_inicial' => 'required|numeric',
        ]);

        $data = $request->all();
        $data['saldo_actual'] = $request->saldo_inicial;
        $data['estado'] = 'CERRADA'; // Default state
        $data['fecha_apertura'] = now()->toDateString();
        $data['hora_apertura'] = now()->toTimeString();

        \App\Models\Caja::create($data);

        return redirect()->route('cajas.index')->with('success', 'Caja creada correctamente.');
    }

    public function edit(\App\Models\Caja $caja)
    {
        $this->authorize('cajas.index');
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $usuarios = \App\Models\User::all();
        return view('caja.cajas.edit', compact('caja', 'sucursales', 'usuarios'));
    }

    public function update(Request $request, \App\Models\Caja $caja)
    {
        $this->authorize('cajas.index');
        $request->validate([
            'nombre' => 'required|string|max:100',
            'sucursal_id' => 'required|exists:sucursales,id',
            'responsable_id' => 'required|exists:users,id',
            'moneda' => 'required|in:PEN,USD',
            'saldo_inicial' => 'required|numeric',
        ]);

        $caja->update($request->all());

        return redirect()->route('cajas.index')->with('success', 'Caja actualizada correctamente.');
    }

    public function destroy(\App\Models\Caja $caja)
    {
        $this->authorize('cajas.index');
        $caja->delete();
        return redirect()->route('cajas.index')->with('success', 'Caja eliminada correctamente.');
    }

    public function abrir(\App\Models\Caja $caja)
    {
        $this->authorize('cajas.index');
        
        if ($caja->estado == 'ABIERTA') {
            return back()->with('warning', 'La caja ya se encuentra abierta.');
        }

        $caja->update([
            'estado' => 'ABIERTA',
            'fecha_apertura' => now()->toDateString(),
            'hora_apertura' => now()->toTimeString(),
            'fecha_cierre' => null,
            'hora_cierre' => null,
        ]);

        \App\Models\MovimientoCaja::create([
            'caja_id' => $caja->id,
            'tipo' => 'APERTURA',
            'descripcion' => 'Apertura de caja con saldo: ' . $caja->saldo_actual,
            'metodo_pago' => 'EFECTIVO',
            'monto' => $caja->saldo_actual,
            'moneda' => $caja->moneda,
            'estado' => 'CONFIRMADO',
            'usuario_id' => \Auth::id(),
        ]);

        return redirect()->route('cajas.index')->with('success', 'Caja abierta correctamente.');
    }

    public function cerrar(\App\Models\Caja $caja)
    {
        $this->authorize('cajas.index');

        if ($caja->estado == 'CERRADA') {
            return back()->with('warning', 'La caja ya se encuentra cerrada.');
        }

        $caja->update([
            'estado' => 'CERRADA',
            'fecha_cierre' => now()->toDateString(),
            'hora_cierre' => now()->toTimeString(),
        ]);

        \App\Models\MovimientoCaja::create([
            'caja_id' => $caja->id,
            'tipo' => 'CIERRE',
            'descripcion' => 'Cierre de caja con saldo final: ' . $caja->saldo_actual,
            'metodo_pago' => 'EFECTIVO',
            'monto' => $caja->saldo_actual,
            'moneda' => $caja->moneda,
            'estado' => 'CONFIRMADO',
            'usuario_id' => \Auth::id(),
        ]);

        return redirect()->route('cajas.index')->with('success', 'Caja cerrada correctamente.');
    }
}
