<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use App\Models\LibroReclamacion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LibroReclamacionController extends Controller
{
    // Parte Administrativa (Requiere Auth)
    public function index()
    {
        $reclamaciones = LibroReclamacion::orderBy('fecha_reclamacion', 'desc')->paginate(10);
        return view('sistema.reclamaciones.index', compact('reclamaciones'));
    }

    public function show(LibroReclamacion $reclamacion)
    {
        return view('sistema.reclamaciones.show', compact('reclamacion'));
    }

    public function responder(Request $request, LibroReclamacion $reclamacion)
    {
        $request->validate([
            'acciones_tomadas' => 'required|string',
            'estado' => 'required|in:En Proceso,Resuelto,Cerrado',
        ]);

        $reclamacion->update([
            'acciones_tomadas' => $request->acciones_tomadas,
            'estado' => $request->estado,
            'fecha_respuesta' => now(),
        ]);

        return redirect()->back()->with('success', 'Respuesta registrada correctamente.');
    }

    // Parte Pública (Sin Auth)
    public function create()
    {
        return view('sistema.reclamaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'tipo_documento' => 'required|string',
            'numero_documento' => 'required|string',
            'direccion' => 'required|string',
            'telefono' => 'required|string',
            'email' => 'required|email',
            'tipo_reclamacion' => 'required|in:Reclamo,Queja',
            'detalle_reclamacion' => 'required|string',
            'pedido_consumidor' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Generar Correlativo: 2024-0001
            $anio = Carbon::now()->year;
            $ultimo = LibroReclamacion::whereYear('fecha_reclamacion', $anio)->orderBy('id', 'desc')->first();
            $numero = $ultimo ? ((int) explode('-', $ultimo->correlativo)[1]) + 1 : 1;
            $correlativo = $anio . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);

            $reclamacion = LibroReclamacion::create([
                'correlativo' => $correlativo,
                'fecha_reclamacion' => now(),
                'nombre_completo' => $request->nombre_completo,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'direccion' => $request->direccion,
                'telefono' => $request->telefono,
                'email' => $request->email,
                'es_menor' => $request->has('es_menor'),
                'nombre_apoderado' => $request->nombre_apoderado,
                'tipo_bien' => $request->tipo_bien ?? 'Servicio',
                'monto_reclamado' => $request->monto_reclamado,
                'descripcion_bien' => $request->descripcion_bien,
                'tipo_reclamacion' => $request->tipo_reclamacion,
                'detalle_reclamacion' => $request->detalle_reclamacion,
                'pedido_consumidor' => $request->pedido_consumidor,
                'estado' => 'Pendiente',
            ]);

            DB::commit();

            return view('sistema.reclamaciones.success', compact('reclamacion'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al registrar su reclamación: ' . $e->getMessage());
        }
    }
}
