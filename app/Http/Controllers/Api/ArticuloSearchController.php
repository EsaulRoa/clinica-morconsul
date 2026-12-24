<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use Illuminate\Http\Request;

class ArticuloSearchController extends Controller
{
    public function findByBarcode(Request $request)
    {
        $barcode = $request->query('barcode');

        if (!$barcode) {
            return response()->json(['success' => false, 'message' => 'Código no proporcionado'], 400);
        }

        $articulo = Articulo::where('codigo_barras', $barcode)
            ->where('activo', true)
            ->first();

        if (!$articulo) {
            return response()->json(['success' => false, 'message' => 'Producto no encontrado'], 404);
        }

        return response()->json([
            'success' => true,
            'articulo' => [
                'id' => $articulo->id,
                'nombre' => $articulo->nombre,
                'precio' => $articulo->precio_venta,
                'stock' => 0, // Podríamos cargar stock real si fuera necesario
                'tipo' => $articulo->getTipoAttribute()
            ]
        ]);
    }
}
