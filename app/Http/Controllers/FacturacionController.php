<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\ComprobanteSunat;
use App\Models\EmpresaSunat;
use App\Services\SunatService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Exception;

class FacturacionController extends Controller
{
    public function index()
    {
        $comprobantes = ComprobanteSunat::with('venta.cliente')->orderBy('created_at', 'desc')->paginate(10);
        $pendientes = Venta::whereDoesntHave('comprobanteSunat')->count();
        
        return view('facturacion.index', compact('comprobantes', 'pendientes'));
    }

    public function emitir($venta_id)
    {
        $venta = Venta::with(['cliente', 'detalles.articulo', 'sucursal'])->findOrFail($venta_id);

        try {
            $sunatService = new SunatService();
            $result = $sunatService->emitirVenta($venta);

            if ($result['success']) {
                return redirect()->route('facturacion.index')->with('success', $result['message']);
            } else {
                return redirect()->route('facturacion.index')->with('error', $result['message']);
            }
        } catch (Exception $e) {
            return redirect()->route('facturacion.index')->with('error', 'Error al emitir comprobante: ' . $e->getMessage());
        }
    }

    public function monitor()
    {
        $ventas_pendientes = Venta::whereDoesntHave('comprobanteSunat')->orderBy('fecha_emision', 'desc')->paginate(10);
        return view('facturacion.monitor', compact('ventas_pendientes'));
    }

    public function configuracion()
    {
        $sunat = EmpresaSunat::first() ?: new EmpresaSunat();
        return view('facturacion.configuracion', compact('sunat'));
    }

    public function updateConfiguracion(Request $request)
    {
        $request->validate([
            'ruc'               => 'required|string|size:11',
            'razon_social'      => 'required|string|max:255',
            'nombre_comercial'  => 'nullable|string|max:255',
            'usuario_sol'       => 'required|string',
            'clave_sol'         => 'required|string',
            'certificado'       => 'nullable|file',
            'certificado_clave' => 'nullable|string',
            'client_id'         => 'nullable|string',
            'client_secret'     => 'nullable|string',
            'entorno'           => 'required|in:beta,produccion',
        ]);

        $sunat = EmpresaSunat::first() ?: new EmpresaSunat();
        
        $data = $request->except(['certificado']);
        
        if ($request->hasFile('certificado')) {
            // Eliminar anterior si existe
            if ($sunat->certificado_path && Storage::exists($sunat->certificado_path)) {
                Storage::delete($sunat->certificado_path);
            }
            $path = $request->file('certificado')->store('sunat/certificados');
            $data['certificado_path'] = $path;
        }

        $sunat->fill($data);
        $sunat->save();

        return back()->with('success', 'Configuración SUNAT actualizada correctamente.');
    }
}
