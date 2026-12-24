<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Articulo;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\UnidadMedida;
use App\Models\Especialidad;
use App\Models\Anaquel;

class ArticuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articulos = Articulo::with(['categoria', 'marca', 'unidadMedida'])->latest()->paginate(10);
        return view('maestro.articulos.index', compact('articulos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::where('activo', true)->get();
        $marcas = Marca::where('activo', true)->get();
        $unidades = UnidadMedida::where('activo', true)->get();
        $especialidades = Especialidad::where('activo', true)->get();
        $anaqueles = Anaquel::where('activo', true)->get();
        
        return view('maestro.articulos.create', compact('categorias', 'marcas', 'unidades', 'especialidades', 'anaqueles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|unique:articulos,codigo',
            'nombre' => 'required|string|max:200',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'nullable|exists:marcas,id',
            'unidad_medida_id' => 'required|exists:unidades_medida,id',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'nullable|numeric|min:0',
            'especialidad_id' => 'nullable|exists:especialidades,id',
            'codigo_barras' => 'nullable|string|max:100|unique:articulos,codigo_barras',
            'anaquel_id' => 'nullable|exists:anaqueles,id',
        ]);

        Articulo::create($validated);

        return redirect()->route('articulos.index')
            ->with('success', 'Artículo creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Articulo $articulo)
    {
        $categorias = Categoria::where('activo', true)->get();
        $marcas = Marca::where('activo', true)->get();
        $unidades = UnidadMedida::where('activo', true)->get();
        $especialidades = Especialidad::where('activo', true)->get();
        $anaqueles = Anaquel::where('activo', true)->get();

        return view('maestro.articulos.edit', compact('articulo', 'categorias', 'marcas', 'unidades', 'especialidades', 'anaqueles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Articulo $articulo)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|unique:articulos,codigo,' . $articulo->id,
            'nombre' => 'required|string|max:200',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'nullable|exists:marcas,id',
            'unidad_medida_id' => 'required|exists:unidades_medida,id',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'nullable|numeric|min:0',
            'especialidad_id' => 'nullable|exists:especialidades,id',
            'codigo_barras' => 'nullable|string|max:100|unique:articulos,codigo_barras,' . $articulo->id,
            'anaquel_id' => 'nullable|exists:anaqueles,id',
        ]);

        $articulo->update($validated);

        return redirect()->route('articulos.index')
            ->with('success', 'Artículo actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Articulo $articulo)
    {
        $this->authorize('articulos.delete');
        $articulo->delete();

        return redirect()->route('articulos.index')
            ->with('success', 'Artículo eliminado correctamente.');
    }
}
