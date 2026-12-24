<?php

namespace App\Http\Controllers\Maestro;

use App\Http\Controllers\Controller;
use App\Models\Anaquel;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class AnaquelController extends Controller
{
    public function index()
    {
        $anaqueles = Anaquel::with('sucursal')->withCount('articulos')->paginate(15);
        return view('maestro.anaqueles.index', compact('anaqueles'));
    }

    public function create()
    {
        $sucursales = Sucursal::all();
        return view('maestro.anaqueles.create', compact('sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'sucursal_id' => 'nullable|exists:sucursales,id',
            'activo' => 'boolean',
        ]);

        Anaquel::create($request->all());

        return redirect()->route('anaqueles.index')->with('success', 'Anaquel creado correctamente.');
    }

    public function edit(Anaquel $anaquel)
    {
        $sucursales = Sucursal::all();
        return view('maestro.anaqueles.edit', compact('anaquel', 'sucursales'));
    }

    public function update(Request $request, Anaquel $anaquel)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'sucursal_id' => 'nullable|exists:sucursales,id',
            'activo' => 'boolean',
        ]);

        $anaquel->update($request->all());

        return redirect()->route('anaqueles.index')->with('success', 'Anaquel actualizado correctamente.');
    }

    public function destroy(Anaquel $anaquel)
    {
        if ($anaquel->articulos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar un anaquel que tiene artículos vinculados.');
        }

        $anaquel->delete();
        return redirect()->route('anaqueles.index')->with('success', 'Anaquel eliminado correctamente.');
    }

    public function printTags()
    {
        $anaqueles = Anaquel::with('sucursal')->where('activo', true)->get();
        $pdf = Pdf::loadView('maestro.anaqueles.pdf_tags', compact('anaqueles'));
        return $pdf->stream('etiquetas_anaqueles.pdf');
    }

    public function printSingleTag(Anaquel $anaquel)
    {
        $anaqueles = collect([$anaquel]);
        $pdf = Pdf::loadView('maestro.anaqueles.pdf_tags', compact('anaqueles'));
        return $pdf->stream('etiqueta_' . $anaquel->qr_token . '.pdf');
    }

    public function getArticulos(Anaquel $anaquel)
    {
        $articulos = $anaquel->articulos()->with(['categoria', 'stocks'])->get()->map(function($art) {
            return [
                'id' => $art->id,
                'nombre' => $art->nombre,
                'categoria' => $art->categoria->nombre ?? 'N/A',
                'stock' => $art->stocks->sum('stock_actual'),
                'unidad' => $art->unidadMedida->simbolo ?? 'UND'
            ];
        });

        return response()->json($articulos);
    }

    public function updateStock(Request $request, Articulo $articulo)
    {
        $request->validate([
            'cantidad' => 'required|numeric|min:0',
            'almacen_id' => 'nullable|exists:almacenes,id'
        ]);

        // Si no se especifica almacén, usamos el primero activo o uno por defecto
        $almacenId = $request->almacen_id ?? \App\Models\Almacen::where('activo', true)->first()->id;

        $stock = \App\Models\Stock::updateOrCreate(
            ['articulo_id' => $articulo->id, 'almacen_id' => $almacenId],
            ['stock_actual' => $request->cantidad]
        );

        return response()->json([
            'success' => true,
            'message' => 'Stock actualizado',
            'nuevo_stock' => $stock->stock_actual
        ]);
    }
}
