<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\CuentaPorCobrar;
use App\Models\Stock;
use App\Models\Articulo;
use App\Models\Persona;
use App\Models\Cita;
use App\Models\Gasto;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        // 1. Citas por Estado (Data para gráfico de pie)
        $citasPorEstado = Cita::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();

        // 2. Ventas vs Gastos mensualmente (Últimos 6 meses)
        $meses = [];
        $ventasData = [];
        $gastosData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $meses[] = $month->translatedFormat('M');
            
            $ventasData[] = Venta::whereMonth('fecha_emision', $month->month)
                ->whereYear('fecha_emision', $month->year)
                ->sum('total');
                
            $gastosData[] = Gasto::whereMonth('fecha', $month->month)
                ->whereYear('fecha', $month->year)
                ->sum('monto');
        }

        // 3. Médicos más productivos (Top 5)
        $topMedicos = Persona::where('tipo', 'EMPLEADO')
            ->withCount('citas')
            ->orderBy('citas_count', 'desc')
            ->take(5)
            ->get();

        // 4. Datos generales
        $stats = [
            'total_pacientes' => Persona::where('tipo', 'PACIENTE')->count(),
            'ingresos_mes' => Venta::whereMonth('fecha_emision', now()->month)->sum('total'),
            'citas_pendientes' => Cita::where('estado', 'PENDIENTE')->count(),
            'stock_bajo' => DB::table('articulos')
                ->join('stocks', 'articulos.id', '=', 'stocks.articulo_id')
                ->whereRaw('stocks.stock_actual <= articulos.stock_minimo')
                ->count()
        ];

        return view('reportes.index', compact('citasPorEstado', 'meses', 'ventasData', 'gastosData', 'topMedicos', 'stats'));
    }

    /**
     * Medico productivity report
     */
    public function medicoProductivity(Request $request)
    {
        $fecha_inicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fecha_fin = $request->fecha_fin ?? now()->toDateString();

        $medicos = Persona::where('tipo', 'EMPLEADO')
            ->with(['especialidades'])
            ->withCount(['citas as total_citas' => function($query) use ($fecha_inicio, $fecha_fin) {
                $query->whereBetween('fecha_cita', [$fecha_inicio, $fecha_fin]);
            }])
            ->withCount(['citas as atendidas' => function($query) use ($fecha_inicio, $fecha_fin) {
                $query->where('estado', 'ATENDIDA')
                      ->whereBetween('fecha_cita', [$fecha_inicio, $fecha_fin]);
            }])
            ->withCount(['citas as canceladas' => function($query) use ($fecha_inicio, $fecha_fin) {
                $query->where('estado', 'CANCELADA')
                      ->whereBetween('fecha_cita', [$fecha_inicio, $fecha_fin]);
            }])
            ->withCount(['citas as no_asistio' => function($query) use ($fecha_inicio, $fecha_fin) {
                $query->where('estado', 'NO_ASISTIO')
                      ->whereBetween('fecha_cita', [$fecha_inicio, $fecha_fin]);
            }])
            ->get();

        // Calcular ingresos por médico
        $medicos = $medicos->map(function($medico) use ($fecha_inicio, $fecha_fin) {
            $ingresos = Venta::whereHas('detalles', function($query) use ($medico) {
                $query->whereHas('articulo', function($q) use ($medico) {
                    $q->where('medico_id', $medico->id);
                });
            })
            ->whereBetween('fecha_emision', [$fecha_inicio, $fecha_fin])
            ->sum('total');

            $medico->ingresos_generados = $ingresos;
            $medico->tasa_efectividad = $medico->total_citas > 0 
                ? round(($medico->atendidas / $medico->total_citas) * 100, 2) 
                : 0;
            
            return $medico;
        });

        // Ordenar por total de citas
        $medicos = $medicos->sortByDesc('total_citas');

        // Estadísticas generales
        $estadisticas = [
            'total_citas' => $medicos->sum('total_citas'),
            'total_atendidas' => $medicos->sum('atendidas'),
            'total_canceladas' => $medicos->sum('canceladas'),
            'total_no_asistio' => $medicos->sum('no_asistio'),
            'total_ingresos' => $medicos->sum('ingresos_generados'),
            'promedio_efectividad' => $medicos->avg('tasa_efectividad'),
        ];
            
        return view('reportes.productividad_medica', compact('medicos', 'estadisticas', 'fecha_inicio', 'fecha_fin'));
    }

    public function ventas(Request $request)
    {
        $fecha_inicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fecha_fin = $request->fecha_fin ?? now()->toDateString();

        $ventas = Venta::with(['cliente'])
            ->whereBetween('fecha_emision', [$fecha_inicio, $fecha_fin])
            ->get();
        
        $total_ventas = $ventas->sum('total');

        return view('reportes.ventas', compact('ventas', 'fecha_inicio', 'fecha_fin', 'total_ventas'));
    }

    public function cuentasCobrar()
    {
        $cuentas = CuentaPorCobrar::with(['cliente', 'venta'])
            ->where('estado', '!=', 'PAGADA')
            ->get();
        
        $total_pendiente = $cuentas->sum('saldo_actual');

        return view('reportes.cuentas_cobrar', compact('cuentas', 'total_pendiente'));
    }

    public function stock()
    {
        $stocks = Stock::with(['articulo.categoria', 'almacen.sucursal'])->get();
        return view('reportes.stock', compact('stocks'));
    }

    public function citasMedicas(Request $request)
    {
        $periodo = $request->get('periodo', 'diario');
        $fecha = $request->get('fecha', now()->toDateString());
        
        $query = Cita::with(['paciente', 'medico', 'especialidad', 'sucursal']);
        
        switch ($periodo) {
            case 'diario':
                $query->whereDate('fecha_cita', $fecha);
                $titulo = 'Reporte Diario - ' . \Carbon\Carbon::parse($fecha)->format('d/m/Y');
                break;
                
            case 'semanal':
                $fechaInicio = \Carbon\Carbon::parse($fecha)->startOfWeek();
                $fechaFin = \Carbon\Carbon::parse($fecha)->endOfWeek();
                $query->whereBetween('fecha_cita', [$fechaInicio, $fechaFin]);
                $titulo = 'Reporte Semanal - ' . $fechaInicio->format('d/m/Y') . ' al ' . $fechaFin->format('d/m/Y');
                break;
                
            case 'mensual':
                $mes = $request->get('mes', now()->month);
                $anio = $request->get('anio', now()->year);
                $query->whereMonth('fecha_cita', $mes)
                      ->whereYear('fecha_cita', $anio);
                $titulo = 'Reporte Mensual - ' . \Carbon\Carbon::create($anio, $mes)->translatedFormat('F Y');
                break;
        }
        
        $citas = $query->orderBy('fecha_cita', 'desc')
                       ->orderBy('hora_inicio', 'asc')
                       ->get();
        
        // Estadísticas
        $estadisticas = [
            'total' => $citas->count(),
            'pendientes' => $citas->where('estado', 'PENDIENTE')->count(),
            'confirmadas' => $citas->where('estado', 'CONFIRMADA')->count(),
            'atendidas' => $citas->where('estado', 'ATENDIDA')->count(),
            'canceladas' => $citas->where('estado', 'CANCELADA')->count(),
            'no_asistio' => $citas->where('estado', 'NO_ASISTIO')->count(),
        ];
        
        // Citas por médico
        $citasPorMedico = $citas->groupBy('medico_id')->map(function($grupo) {
            return [
                'medico' => $grupo->first()->medico->nombre_completo ?? 'Sin médico',
                'total' => $grupo->count(),
                'atendidas' => $grupo->where('estado', 'ATENDIDA')->count(),
            ];
        })->sortByDesc('total');
        
        // Citas por especialidad
        $citasPorEspecialidad = $citas->groupBy('especialidad_id')->map(function($grupo) {
            return [
                'especialidad' => $grupo->first()->especialidad->nombre ?? 'Sin especialidad',
                'total' => $grupo->count(),
            ];
        })->sortByDesc('total');
        
        return view('reportes.citas_medicas', compact(
            'citas', 
            'estadisticas', 
            'citasPorMedico', 
            'citasPorEspecialidad',
            'periodo', 
            'fecha', 
            'titulo'
        ));
    }
}
