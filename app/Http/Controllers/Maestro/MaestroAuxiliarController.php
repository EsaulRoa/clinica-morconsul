<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\UnidadMedida;
use App\Models\Especialidad;
use Illuminate\Http\Request;

class MaestroAuxiliarController extends Controller
{
    // CATEGORIAS
    public function categoriasIndex()
    {
        $categorias = Categoria::paginate(10);
        return view('maestro.auxiliares.categorias', compact('categorias'));
    }

    public function categoriasStore(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:100|unique:categorias']);
        Categoria::create($request->all());
        return back()->with('success', 'Categoría creada.');
    }

    // MARCAS
    public function marcasIndex()
    {
        $marcas = Marca::paginate(10);
        return view('maestro.auxiliares.marcas', compact('marcas'));
    }

    public function marcasStore(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:100|unique:marcas']);
        Marca::create($request->all());
        return back()->with('success', 'Marca creada.');
    }

    // UNIDADES DE MEDIDA
    public function unidadesIndex()
    {
        $unidades = UnidadMedida::paginate(10);
        return view('maestro.auxiliares.unidades', compact('unidades'));
    }

    public function unidadesStore(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'simbolo' => 'required|string|max:10'
        ]);
        UnidadMedida::create($request->all());
        return back()->with('success', 'Unidad de medida creada.');
    }

    // ESPECIALIDADES
    public function especialidadesIndex()
    {
        $especialidades = Especialidad::paginate(10);
        return view('maestro.auxiliares.especialidades', compact('especialidades'));
    }

    public function especialidadesStore(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:100|unique:especialidades']);
        Especialidad::create($request->all());
        return back()->with('success', 'Especialidad creada.');
    }
}
