<?php

namespace App\Http\Controllers\Medico;

use App\Http\Controllers\Controller;
use App\Models\Comision;
use App\Models\Persona;
use Illuminate\Http\Request;

class ComisionController extends Controller
{
    public function index()
    {
        $this->authorize('comisiones.index');
        $comisiones = Comision::with(['medico', 'paciente'])->orderBy('fecha_comision', 'desc')->paginate(15);
        return view('medico.comisiones.index', compact('comisiones'));
    }

    public function create()
    {
        $this->authorize('comisiones.create');
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        return view('medico.comisiones.create', compact('medicos', 'pacientes'));
    }

    public function store(Request $request)
    {
        $this->authorize('comisiones.create');
        $request->validate([
            'medico_id' => 'required|exists:personas,id',
            'paciente_referido_id' => 'required|exists:personas,id',
            'monto_venta' => 'required|numeric|min:0',
            'porcentaje_comision' => 'required|numeric|min:0|max:100',
            'fecha_comision' => 'required|date',
        ]);

        $monto_comision = ($request->monto_venta * $request->porcentaje_comision) / 100;

        Comision::create([
            'medico_id' => $request->medico_id,
            'paciente_referido_id' => $request->paciente_referido_id,
            'monto_venta' => $request->monto_venta,
            'porcentaje_comision' => $request->porcentaje_comision,
            'monto_comision' => $monto_comision,
            'fecha_comision' => $request->fecha_comision,
            'concepto' => $request->concepto,
            'observaciones' => $request->observaciones,
            'estado' => 'PENDIENTE'
        ]);

        return redirect()->route('comisiones.index')->with('success', 'Comisión registrada correctamente.');
    }

    public function show(Comision $comisione)
    {
        $this->authorize('comisiones.index');
        $comisione->load(['medico', 'paciente']);
        return view('medico.comisiones.show', compact('comisione'));
    }

    public function edit(Comision $comisione)
    {
        $this->authorize('comisiones.edit');
        $medicos = Persona::where('tipo', 'MEDICO')->get();
        $pacientes = Persona::where('tipo', 'PACIENTE')->get();
        return view('medico.comisiones.edit', compact('comisione', 'medicos', 'pacientes'));
    }

    public function update(Request $request, Comision $comisione)
    {
        $this->authorize('comisiones.edit');
        $request->validate([
            'medico_id' => 'required|exists:personas,id',
            'paciente_referido_id' => 'required|exists:personas,id',
            'monto_venta' => 'required|numeric|min:0',
            'porcentaje_comision' => 'required|numeric|min:0|max:100',
            'fecha_comision' => 'required|date',
        ]);

        $monto_comision = ($request->monto_venta * $request->porcentaje_comision) / 100;

        $comisione->update([
            'medico_id' => $request->medico_id,
            'paciente_referido_id' => $request->paciente_referido_id,
            'monto_venta' => $request->monto_venta,
            'porcentaje_comision' => $request->porcentaje_comision,
            'monto_comision' => $monto_comision,
            'fecha_comision' => $request->fecha_comision,
            'concepto' => $request->concepto,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('comisiones.index')->with('success', 'Comisión actualizada correctamente.');
    }

    public function destroy(Comision $comisione)
    {
        $this->authorize('comisiones.delete');
        $comisione->delete();
        return redirect()->route('comisiones.index')->with('success', 'Comisión eliminada correctamente.');
    }

    public function pagar($id)
    {
        $this->authorize('comisiones.edit');
        $comision = Comision::findOrFail($id);
        $comision->update([
            'estado' => 'PAGADA',
            'fecha_pago' => now()
        ]);
        return back()->with('success', 'Comisión marcada como pagada.');
    }
}
