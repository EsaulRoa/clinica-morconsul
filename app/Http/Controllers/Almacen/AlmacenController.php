<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\Anaquel;
use App\Models\Articulo;
use Illuminate\Http\Request;

class AlmacenController extends Controller
{
    public function showAnaquel($token)
    {
        $anaquel = Anaquel::where('qr_token', $token)->firstOrFail();
        
        // Cargar artículos vinculados a este anaquel con su stock actual
        // Nota: Asumimos que el stock se guarda en la tabla 'stocks' vinculada a sucursales
        $articulos = Articulo::where('anaquel_id', $anaquel->id)
            ->with(['categoria', 'stocks'])
            ->get();

        return view('almacen.anaquel_detalle', compact('anaquel', 'articulos'));
    }
}
