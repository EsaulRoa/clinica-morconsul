<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BancoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bancos = \App\Models\Banco::paginate(10);
        return view('caja.bancos.index', compact('bancos'));
    }

    public function create()
    {
        return view('caja.bancos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:100',
            'nombre_corto' => 'nullable|string|max:50',
            'activo' => 'boolean',
        ]);

        \App\Models\Banco::create($request->all());

        return redirect()->route('bancos.index')->with('success', 'Banco creado correctamente.');
    }

    public function edit(\App\Models\Banco $banco)
    {
        $this->authorize('cuentas-bancarias.edit');
        return view('caja.bancos.edit', compact('banco'));
    }

    public function update(Request $request, \App\Models\Banco $banco)
    {
        $this->authorize('cuentas-bancarias.edit');
        $request->validate([
            'codigo' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:100',
            'nombre_corto' => 'nullable|string|max:50',
            'activo' => 'boolean',
        ]);

        $banco->update($request->all());

        return redirect()->route('bancos.index')->with('success', 'Banco actualizado correctamente.');
    }

    public function destroy(\App\Models\Banco $banco)
    {
        $banco->delete();
        return redirect()->route('bancos.index')->with('success', 'Banco eliminado correctamente.');
    }
}
