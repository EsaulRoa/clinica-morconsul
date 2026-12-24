<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PreVenta;
use App\Models\Articulo;
use App\Models\Categoria;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class PreVentaController extends Controller
{
    public function index()
    {
        $preventas = PreVenta::with(['vendedor', 'detalles'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('ventas.preventa.index', compact('preventas'));
    }

    public function create()
    {
        $categorias = Categoria::where('activo', true)->get();
        // Cargamos artículos con stock y anaquel
        $articulos = Articulo::with(['categoria', 'anaquel', 'stocks'])->where('activo', true)->get();
        
        return view('ventas.preventa.create', compact('categorias', 'articulos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.articulo_id' => 'required|exists:articulos,id',
            'items.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        $preVenta = \DB::transaction(function() use ($validated) {
            $token = 'PED-' . strtoupper(Str::random(8));
            
            $preVenta = PreVenta::create([
                'token_qr' => $token,
                'vendedor_id' => auth()->id(),
                'total' => 0, // Se calculará abajo
                'estado' => 'PENDIENTE'
            ]);

            $total = 0;
            foreach ($validated['items'] as $item) {
                $articulo = Articulo::find($item['articulo_id']);
                $subtotal = $item['cantidad'] * $articulo->precio_venta;
                
                $preVenta->detalles()->create([
                    'articulo_id' => $item['articulo_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $articulo->precio_venta
                ]);
                
                $total += $subtotal;
            }

            $preVenta->update(['total' => $total]);
            return $preVenta;
        });

        return response()->json([
            'success' => true,
            'token' => $preVenta->token_qr,
            'redirect' => route('preventas.ticket', $preVenta->token_qr)
        ]);
    }

    public function ticket(string $token)
    {
        $preVenta = PreVenta::with(['detalles.articulo.anaquel', 'vendedor'])->where('token_qr', $token)->firstOrFail();
        
        // Generar QR
        $qrCode = QrCode::format('svg')->size(150)->generate($preVenta->token_qr);
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCode);

        return view('ventas.preventa.ticket', compact('preVenta', 'qrBase64'));
    }

    public function getPreVenta(string $token)
    {
        $preVenta = PreVenta::with(['detalles.articulo.anaquel', 'detalles.articulo.categoria'])
            ->where('token_qr', $token)
            ->where('estado', 'PENDIENTE')
            ->first();

        if (!$preVenta) {
            return response()->json(['error' => 'Pedido no encontrado'], 404);
        }

        if ($preVenta->estado !== 'PENDIENTE') {
            return response()->json(['error' => 'ESTE PEDIDO YA FUE PROCESADO O ESTÁ ANULADO (Estado: ' . $preVenta->estado . ')'], 400);
        }

        $items = $preVenta->detalles->map(function ($det) {
            return [
                'id' => $det->articulo_id,
                'nombre' => $det->articulo->nombre,
                'precio' => $det->precio_unitario,
                'cantidad' => $det->cantidad,
                'ubicacion' => $det->articulo->anaquel->nombre ?? 'S/U',
                'categoria' => $det->articulo->categoria->nombre ?? 'S/C'
            ];
        });

        return response()->json([
            'token' => $preVenta->token_qr,
            'items' => $items
        ]);
    }
}
