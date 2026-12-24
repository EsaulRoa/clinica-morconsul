<?php

namespace App\Http\Controllers\Creditos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LetraPorPagar;
use App\Models\LetraPorCobrar;
use App\Models\CuentaPorPagar;
use App\Models\CuentaPorCobrar;
use App\Models\AlertaLetra;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LetraController extends Controller
{
    public function index()
    {
        $letras_pagar = LetraPorPagar::with(['cuentaPagar', 'proveedor'])->orderBy('fecha_vencimiento', 'asc')->paginate(10, ['*'], 'page_lp');
        $letras_cobrar = LetraPorCobrar::with(['cuentaCobrar', 'cliente'])->orderBy('fecha_vencimiento', 'asc')->paginate(10, ['*'], 'page_lc');
        
        $alertas = AlertaLetra::with('letra')->where('estado', 'PENDIENTE')->take(10)->get();

        return view('creditos.letras.index', compact('letras_pagar', 'letras_cobrar', 'alertas'));
    }

    public function createPagar(Request $request)
    {
        $cuenta = CuentaPorPagar::with('proveedor', 'compra')->findOrFail($request->cuenta_id);
        return view('creditos.letras.create_pagar', compact('cuenta'));
    }

    public function storePagar(Request $request)
    {
        $request->validate([
            'cuenta_por_pagar_id' => 'required|exists:cuentas_por_pagar,id',
            'numero_letra' => 'required|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $letra = LetraPorPagar::create([
                'cuenta_por_pagar_id' => $request->cuenta_por_pagar_id,
                'persona_id' => CuentaPorPagar::find($request->cuenta_por_pagar_id)->persona_id,
                'numero_letra' => $request->numero_letra,
                'monto' => $request->monto,
                'fecha_vencimiento' => $request->fecha_vencimiento,
                'estado' => 'PENDIENTE',
            ]);

            // Crear alerta
            AlertaLetra::create([
                'letra_id' => $letra->id,
                'letra_type' => LetraPorPagar::class,
                'user_id' => Auth::id(),
                'fecha_alerta' => date('Y-m-d', strtotime($request->fecha_vencimiento . ' -3 days')),
                'mensaje' => "Letra por Pagar {$letra->numero_letra} vence pronto.",
                'estado' => 'PENDIENTE',
            ]);

            DB::commit();
            return redirect()->route('letras.index')->with('success', 'Letra por pagar registrada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function createCobrar(Request $request)
    {
        $cuenta = CuentaPorCobrar::with('cliente', 'venta')->findOrFail($request->cuenta_id);
        return view('creditos.letras.create_cobrar', compact('cuenta'));
    }

    public function storeCobrar(Request $request)
    {
        $request->validate([
            'cuenta_por_cobrar_id' => 'required|exists:cuentas_por_cobrar,id',
            'numero_letra' => 'required|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_vencimiento' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $letra = LetraPorCobrar::create([
                'cuenta_por_cobrar_id' => $request->cuenta_por_cobrar_id,
                'persona_id' => CuentaPorCobrar::find($request->cuenta_por_cobrar_id)->persona_id,
                'numero_letra' => $request->numero_letra,
                'monto' => $request->monto,
                'fecha_vencimiento' => $request->fecha_vencimiento,
                'estado' => 'PENDIENTE',
            ]);

            // Crear alerta
            AlertaLetra::create([
                'letra_id' => $letra->id,
                'letra_type' => LetraPorCobrar::class,
                'user_id' => Auth::id(),
                'fecha_alerta' => date('Y-m-d', strtotime($request->fecha_vencimiento . ' -3 days')),
                'mensaje' => "Letra por Cobrar {$letra->numero_letra} vence pronto.",
                'estado' => 'PENDIENTE',
            ]);

            DB::commit();
            return redirect()->route('letras.index')->with('success', 'Letra por cobrar registrada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function markAsRead($id)
    {
        $alerta = AlertaLetra::findOrFail($id);
        $alerta->update(['estado' => 'LEIDA']);
        return back()->with('success', 'Alerta marcada como leída');
    }
}
