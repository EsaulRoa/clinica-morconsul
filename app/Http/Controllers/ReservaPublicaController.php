<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Persona;
use App\Models\Sucursal;
use App\Models\Configuracion;
use App\Models\User;
use App\Models\Role;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Articulo;
use App\Models\Caja;
use App\Mail\AccesoPacienteMail;
use App\Mail\ConfirmacionCitaMail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Importar para logs
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

class ReservaPublicaController extends Controller
{
    public function index(Request $request)
    {
        $especialidades = Especialidad::where('activo', true)->get();
        $sucursales = Sucursal::where('activo', true)->get();
        
        $selectedMedicoId = $request->medico_id;
        $selectedEspecialidadId = $request->especialidad_id;

        // Si se seleccionó un médico pero no la especialidad, intentar obtenerla
        if ($selectedMedicoId && !$selectedEspecialidadId) {
            $medico = Persona::find($selectedMedicoId);
            if ($medico) {
                $selectedEspecialidadId = $medico->especialidades->first()?->id;
            }
        }

        // Obtener datos del usuario autenticado para autocompletar (respetando el perfil activo de la sesión)
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $personaAutenticada = null;
        
        if ($user) {
            $activePatientId = session('active_patient_id', $user->persona_id);
            $personaAutenticada = $user->personas()->find($activePatientId) ?? $user->persona;
        }

        // Determinar precio inicial si hay especialidad pre-seleccionada
        $precioInicial = Configuracion::get('precio_cita', 80.00);
        if ($selectedEspecialidadId) {
            $servicio = Articulo::where('especialidad_id', $selectedEspecialidadId)
                ->where('es_servicio', true)
                ->where('activo', true)
                ->first();
            if ($servicio) {
                $precioInicial = $servicio->precio_venta;
            }
        }

        $config = [
            'nombre' => Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'logo' => Configuracion::get('logo_url'),
            'precio_cita' => $precioInicial,
        ];

        return view('landing.reserva.index', compact(
            'especialidades', 'sucursales', 'config', 
            'selectedMedicoId', 'selectedEspecialidadId', 'personaAutenticada'
        ));
    }

    public function getMedicos(Request $request)
    {
        $especialidad_id = $request->especialidad_id;
        
        $medicos = Persona::where('tipo', 'MEDICO')
            ->where('activo', true)
            ->whereHas('especialidades', function($query) use ($especialidad_id) {
                $query->where('especialidades.id', $especialidad_id)
                      ->where('medico_especialidades.activo', true);
            })
            ->get(['personas.id', 'nombres', 'apellidos']);

        // Obtener el precio asociado a esta especialidad
        $servicio = Articulo::where('especialidad_id', $especialidad_id)
            ->where('es_servicio', true)
            ->where('activo', true)
            ->first();
        
        $precio = $servicio ? $servicio->precio_venta : Configuracion::get('precio_cita', 80.00);

        return response()->json([
            'medicos' => $medicos,
            'precio' => (float)$precio
        ]);
    }

    public function getDisponibilidad(Request $request)
    {
        $medico_id = $request->medico_id;
        $fecha = $request->fecha;
        
        if (!$medico_id || !$fecha) return response()->json([]);

        // Generar slots de 30 minutos (Horario ejemplo: 8 AM a 8 PM)
        $inicio = Carbon::createFromTimeString('08:00');
        $fin = Carbon::createFromTimeString('20:00');
        $slots = [];

        // Obtener citas existentes para ese día y médico
        $citasOcupadas = Cita::where('medico_id', $medico_id)
            ->whereDate('fecha_cita', $fecha)
            ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'ATENDIDA'])
            ->get(['hora_inicio', 'hora_fin']);

        $ahora = Carbon::now();
        $esHoy = $ahora->isSameDay(Carbon::parse($fecha));

        while ($inicio->lt($fin)) {
            $slot_inicio = $inicio->format('H:i:s');
            $slot_fin = $inicio->copy()->addMinutes(30)->format('H:i:s');
            
            // 1. Verificar si el slot ya pasó (si es hoy)
            $yaPaso = false;
            if ($esHoy) {
                $tiempoSlot = Carbon::parse($fecha . ' ' . $slot_inicio);
                if ($ahora->gt($tiempoSlot)) {
                    $yaPaso = true;
                }
            }

            // 2. Verificar si el slot está ocupado por otra cita
            $estaOcupado = $citasOcupadas->contains(function ($cita) use ($slot_inicio, $slot_fin) {
                // Normalizar tiempos de la base de datos para asegurar comparación exacta (H:i:s)
                $cita_inicio = Carbon::parse($cita->hora_inicio)->format('H:i:s');
                $cita_fin = Carbon::parse($cita->hora_fin)->format('H:i:s');
                
                // Un slot está ocupado solo si hay un solapamiento real de tiempo
                return ($slot_inicio < $cita_fin && $slot_fin > $cita_inicio);
            });

            if (!$estaOcupado && !$yaPaso) {
                $slots[] = [
                    'inicio' => $inicio->format('H:i'),
                    'fin' => $inicio->copy()->addMinutes(30)->format('H:i'),
                    'label' => $inicio->format('g:i A')
                ];
            }
            
            $inicio->addMinutes(30);
        }

        return response()->json($slots);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'especialidad_id' => 'required|exists:especialidades,id',
            'medico_id' => 'required|exists:personas,id',
            'sucursal_id' => 'required|exists:sucursales,id',
            'fecha_cita' => 'required|date|after_or_equal:today',
            'hora' => 'required',
            'tipo_cita' => 'required|in:PRIMERA_VEZ,CONTROL,SEGUIMIENTO',
            'documento_numero' => 'required|string',
            'documento_tipo' => 'required|string',
            'nombres' => 'required|string',
            'apellidos' => 'required|string',
            'telefono' => 'required|string',
            'email' => 'required|email:rfc,dns',
        ], [
            'email.email' => 'El correo no es válido, proporciona un correo real',
        ]);

        try {
            DB::beginTransaction();

            // 1. Buscar o Crear Paciente (Incluyendo eliminados lógicamente)
            $paciente = Persona::withTrashed()->where('documento_numero', $validated['documento_numero'])->first();
            
            if ($paciente) {
                // Si estaba eliminado, restaurarlo
                if ($paciente->trashed()) {
                    $paciente->restore();
                }
            } else {
                $paciente = Persona::create([
                    'tipo' => 'PACIENTE',
                    'documento_tipo' => $validated['documento_tipo'],
                    'documento_numero' => $validated['documento_numero'],
                    'nombres' => $validated['nombres'],
                    'apellidos' => $validated['apellidos'],
                    'telefono' => $validated['telefono'],
                    'email' => $validated['email'],
                    'activo' => true
                ]);
            }

            // 2. Validar disponibilidad de último minuto
            $hora_fin = Carbon::parse($validated['hora'])->addMinutes(30)->format('H:i:s');
            $existe = Cita::where('medico_id', $validated['medico_id'])
                ->whereDate('fecha_cita', $validated['fecha_cita'])
                ->whereIn('estado', ['PENDIENTE', 'CONFIRMADA', 'PRESENTE'])
                ->where('hora_inicio', '<', $hora_fin)
                ->where('hora_fin', '>', $validated['hora'])
                ->exists();

            if ($existe) {
                throw new \Exception('El horario seleccionado ya no está disponible. Por favor elija otro.');
            }

            // 3. Obtener el servicio y precio de la cita según la Especialidad
            $servicio = Articulo::where('especialidad_id', $validated['especialidad_id'])
                ->where('es_servicio', true)
                ->where('activo', true)
                ->first();

            if ($servicio) {
                $precioCita = $servicio->precio_venta;
                $servicioId = $servicio->id;
            } else {
                // Fallback a configuración si no hay servicio vinculado a la especialidad
                $precioCita = Configuracion::get('precio_cita', 80.00);
                $servicioId = null; 
            }

            // 4. Crear la Cita en estado PENDIENTE_PAGO
            $cita = Cita::create([
                'paciente_id' => $paciente->id,
                'medico_id' => $validated['medico_id'],
                'especialidad_id' => $validated['especialidad_id'],
                'sucursal_id' => $validated['sucursal_id'],
                'fecha_cita' => $validated['fecha_cita'],
                'hora_inicio' => $validated['hora'],
                'hora_fin' => $hora_fin,
                'estado' => 'PENDIENTE_PAGO', // Nuevo estado inicial
                'tipo_cita' => $validated['tipo_cita'],
                'origen' => 'WEB',
                'observaciones' => 'Reserva realizada desde el Portal Web (Pendiente de Pago)',
                'monto_total' => $precioCita, // Guardar el monto
                'servicio_id' => $servicioId, // Vincular el servicio detectado
            ]);

            // --- SIMULACIÓN DE PAGO (Visual Intermedio) ---
            if (config('app.debug') || $request->has('simular_pago')) {
                DB::commit();
                return redirect()->route('reserva.payment_simulate', $cita->id);
            }

            // 5. Configurar Mercado Pago
            MercadoPagoConfig::setAccessToken(config('mercadopago.mp_access_token'));

            $client = new PreferenceClient();
            $preference = $client->create([
                "items" => [
                    [
                        "title" => "Cita Médica en " . $cita->especialidad->nombre . " con Dr/a. " . $cita->medico->apellidos,
                        "quantity" => 1,
                        "unit_price" => (float)$precioCita,
                    ]
                ],
                "external_reference" => $cita->id, // Usar el ID de la cita como referencia externa
                "back_urls" => [
                    "success" => route('reserva.payment_success', ['cita' => $cita->id]),
                    "pending" => route('reserva.payment_pending', ['cita' => $cita->id]),
                    "failure" => route('reserva.payment_failure', ['cita' => $cita->id]),
                ],
                "auto_return" => "approved", // Redirigir automáticamente al éxito si el pago es aprobado
                "notification_url" => route('reserva.webhook'), // URL para IPN
            ]);

            DB::commit();

            // 6. Redirigir al usuario a la pasarela de pago de Mercado Pago
            return redirect($preference->init_point);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al procesar reserva con Mercado Pago: ' . $e->getMessage(), ['exception' => $e, 'request' => $request->all()]);
            return back()->with('error', 'Hubo un error al generar el pago. Intente nuevamente. Detalles: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Muestra la vista de simulación de pago de Mercado Pago.
     */
    public function simulatePayment(Cita $cita)
    {
        $config = [
            'nombre' => Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'logo' => Configuracion::get('logo_url'),
            'precio_cita' => $cita->monto_total,
        ];
        
        return view('landing.reserva.pago-simulado', compact('cita', 'config'));
    }

    /**
     * Métodos para manejar los retornos de Mercado Pago
     */
    public function paymentSuccess(Cita $cita, Request $request)
    {
        // $request->query('collection_id') es el ID de pago de Mercado Pago
        // $request->query('collection_status') es el estado (approved, pending, rejected)
        // $request->query('external_reference') es el ID de la cita

        $paymentId = $request->query('collection_id') ?? $request->query('payment_id');
        $paymentStatus = strtolower($request->query('collection_status') ?? $request->query('status') ?? '');

        Log::info("Retorno de pago para Cita ID {$cita->id}: ID Pago: {$paymentId}, Estado: {$paymentStatus}");

        if ($paymentStatus == 'approved') {
            $cita->update([
                'payment_id' => $paymentId,
                'payment_status' => 'APROBADO',
                'estado' => 'CONFIRMADA',
                'observaciones' => 'Reserva pagada y confirmada vía Mercado Pago. ID de Pago: ' . $paymentId,
            ]);

            // Automatizar usuario y envío de accesos
            $this->ensureUserExistsAndSendEmail($cita->paciente);

            // AUTOMATIZACIÓN: Registrar la Venta (Boleta)
            $this->registrarVentaAutomatica($cita);

            // CORREO DE CONFIRMACIÓN: Se envía siempre a todos
            try {
                Mail::to($cita->paciente->email)->send(new ConfirmacionCitaMail($cita));
                Log::info("Correo de confirmación de cita enviado a: {$cita->paciente->email}");
            } catch (\Exception $e) {
                Log::error("Error al enviar correo de confirmación de cita: {$e->getMessage()}");
            }

            return view('landing.reserva.success', compact('cita'))->with('success', '¡Cita confirmada! Pago recibido.');
        } else {
            // El pago no fue aprobado directamente en el retorno
            Log::warning("Retorno de Mercado Pago no aprobado para cita {$cita->id}. Estado: {$paymentStatus}");
            return redirect()->route('reserva.payment_pending', $cita->id); // Podría ser pending o failure
        }
    }

    public function paymentPending(Cita $cita, Request $request)
    {
        $paymentId = $request->query('collection_id');
        $paymentStatus = $request->query('collection_status');

        $cita->update([
            'payment_id' => $paymentId,
            'payment_status' => 'PENDIENTE',
            'observaciones' => 'Pago de cita en estado PENDIENTE en Mercado Pago. ID de Pago: ' . $paymentId,
        ]);
        return view('landing.reserva.pending', compact('cita'))->with('warning', 'Tu pago está en revisión. Te avisaremos cuando se confirme.');
    }

    public function paymentFailure(Cita $cita, Request $request)
    {
        $paymentId = $request->query('collection_id');
        $paymentStatus = $request->query('collection_status');

        $cita->update([
            'payment_id' => $paymentId,
            'payment_status' => 'RECHAZADO',
            'observaciones' => 'Pago de cita RECHAZADO en Mercado Pago. ID de Pago: ' . $paymentId,
        ]);
        return view('landing.reserva.failure', compact('cita'))->with('error', 'Tu pago ha sido rechazado. Por favor, intenta con otro medio de pago.');
    }

    /**
     * Webhook para recibir notificaciones de Mercado Pago (IPN)
     */
    public function webhook(Request $request)
    {
        // Validar que la notificación viene de Mercado Pago
        // Esto es una simplificación, en producción se debe validar la firma
        // Mercado Pago envía notificaciones de dos formas:
        // 1. Antiguo format (query params: topic=payment&id=123)
        // 2. Nuevo formato (JSON body: {"type": "payment", "data": {"id": "123"}})
        
        $topic = $request->get('topic') ?? $request->get('type');
        $paymentId = $request->get('id') ?? $request->input('data.id');

        if ($topic == 'payment' && $paymentId) {

            try {
                // Configurar Mercado Pago
                MercadoPagoConfig::setAccessToken(config('mercadopago.mp_access_token'));
                
                $client = new \MercadoPago\Client\Payment\PaymentClient();
                $payment = $client->get($paymentId);

                $externalReference = $payment->external_reference; // Cita ID
                $cita = Cita::find($externalReference);

                if ($cita) {
                    if ($payment->status == 'approved' && $cita->estado == 'PENDIENTE_PAGO') {
                        $cita->update([
                            'payment_id' => $paymentId,
                            'payment_status' => 'APROBADO',
                            'estado' => 'CONFIRMADA',
                            'observaciones' => 'Reserva pagada y confirmada vía Mercado Pago (IPN). ID de Pago: ' . $paymentId,
                        ]);

                        // AUTOMATIZACIÓN: Registrar la Venta (Boleta)
                        $this->ensureUserExistsAndSendEmail($cita->paciente);
                        $this->registrarVentaAutomatica($cita);

                        // CORREO DE CONFIRMACIÓN: Se envía siempre a todos (vía Webhook)
                        try {
                            Mail::to($cita->paciente->email)->send(new ConfirmacionCitaMail($cita));
                            Log::info("Correo de confirmación de cita enviado vía Webhook a: {$cita->paciente->email}");
                        } catch (\Exception $e) {
                            Log::error("Error al enviar correo de confirmación vía Webhook: {$e->getMessage()}");
                        }

                        Log::info("Cita {$cita->id} confirmada vía IPN. Pago ID: {$paymentId}");
                    } elseif ($payment->status == 'rejected' && $cita->estado == 'PENDIENTE_PAGO') {
                        $cita->update([
                            'payment_id' => $paymentId,
                            'payment_status' => 'RECHAZADO',
                            'estado' => 'ANULADA', // O un estado similar para pagos rechazados
                            'observaciones' => 'Pago rechazado vía Mercado Pago (IPN). Cita ANULADA. ID de Pago: ' . $paymentId,
                        ]);
                        Log::warning("Cita {$cita->id}: Pago rechazado vía IPN. ID de Pago: {$paymentId}");
                    } elseif ($payment->status == 'pending' && $cita->estado == 'PENDIENTE_PAGO') {
                         $cita->update([
                            'payment_id' => $paymentId,
                            'payment_status' => 'PENDIENTE',
                            'observaciones' => 'Pago de cita en estado PENDIENTE en Mercado Pago (IPN). ID de Pago: ' . $paymentId,
                        ]);
                        Log::info("Cita {$cita->id}: Pago en estado PENDIENTE vía IPN. ID de Pago: {$paymentId}");
                    }
                } else {
                    Log::error("Webhook de Mercado Pago: Cita {$externalReference} no encontrada.");
                }

            } catch (\Exception $e) {
                Log::error('Error al procesar webhook de Mercado Pago: ' . $e->getMessage(), ['exception' => $e, 'request' => $request->all()]);
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
        } else {
            Log::warning('Webhook de Mercado Pago: Tópico no reconocido o sin ID. ' . json_encode($request->all()));
        }

        return response()->json(['status' => 'ok'], 200);
    }

    /**
     * Asegura que el usuario exista, le asigna rol paciente y le vincula la persona (modelo familiar).
     */
    private function ensureUserExistsAndSendEmail(Persona $paciente)
    {
        try {
            // 1. Buscar si ya existe un usuario con ese email
            $user = User::where('email', $paciente->email)->first();
            $password = $paciente->documento_numero; // Contraseña por defecto si es nuevo: su DNI

            if (!$user) {
                // --- ESCENARIO A: USUARIO NUEVO ---
                $user = User::create([
                    'name' => $paciente->nombres . ' ' . $paciente->apellidos,
                    'email' => $paciente->email,
                    'password' => Hash::make($password),
                    'persona_id' => $paciente->id, // El primer paciente es el "Titular"
                ]);

                // Asignar rol de paciente
                $rolPaciente = Role::where('slug', 'paciente')->first();
                if ($rolPaciente) {
                    $user->roles()->sync([$rolPaciente->id]);
                }

                // Vincular en la tabla de relación familiar como TITULAR
                $user->personas()->attach($paciente->id, ['rol' => 'TITULAR']);

                Log::info("Usuario automático nuevo creado para paciente ID: {$paciente->id}");

                // Enviar Correo de bienvenida con accesos
                if ($user->email) {
                    Mail::to($user->email)->send(new AccesoPacienteMail($user, $paciente, $password));
                    Log::info("Correo de acceso enviado a: {$user->email}");
                }
            } else {
                // --- ESCENARIO B: USUARIO EXISTENTE (Cuenta Familiar) ---
                
                // Verificar si ya está vinculado
                if (!$user->personas()->where('persona_id', $paciente->id)->exists()) {
                    // Vincular el nuevo paciente a la cuenta existente como DEPENDIENTE
                    $user->personas()->attach($paciente->id, ['rol' => 'DEPENDIENTE']);
                    Log::info("Nuevo paciente ID: {$paciente->id} vinculado a cuenta familiar existente: {$user->email}");
                    
                    // (Opcional) Podrías enviar un correo avisando que se agregó un perfil a su cuenta
                }

                // Asegurar que tenga el rol paciente (por si era de otro tipo)
                if (!$user->hasRole('paciente')) {
                    $rolPaciente = Role::where('slug', 'paciente')->first();
                    if ($rolPaciente) {
                        $user->roles()->attach($rolPaciente->id);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("Error en la automatización de usuario/email familiar: " . $e->getMessage());
        }
    }

    /**
     * Registra automáticamente una Venta (Boleta) para la cita pagada.
     */
    private function registrarVentaAutomatica(Cita $cita)
    {
        try {
            // Evitar duplicados si ya existe una venta para esta cita
            $existeVenta = Venta::where('observaciones', 'like', '%' . $cita->id . '%')->exists();
            if ($existeVenta) return;

            DB::beginTransaction();

            // Buscar Caja activa y Usuario Admin (evitar fallos por IDs inexistentes)
            $caja = Caja::where('estado', 'ABIERTA')->first() ?? Caja::first();
            $usuario = User::whereHas('roles', function($q) { $q->where('slug', 'admin'); })->first() ?? User::first();

            if (!$caja || !$usuario) {
                throw new \Exception("No se encontró una Caja o Usuario disponible para registrar la venta.");
            }

            // 1. Datos de la Venta
            $venta = new Venta();
            $venta->serie = 'W001'; // Serie para Ventas Web
            $ultimoNumero = Venta::where('serie', $venta->serie)->max('numero') ?? 0;
            $venta->numero = str_pad((int)$ultimoNumero + 1, 8, '0', STR_PAD_LEFT);
            
            $venta->cliente_id = $cita->paciente_id;
            $venta->paciente_id = $cita->paciente_id;
            $venta->sucursal_id = $cita->sucursal_id;
            $venta->caja_id = $caja->id;
            $venta->fecha_emision = now()->toDateString();
            $venta->hora_emision = now()->toTimeString();
            $venta->tipo_documento = 'BOLETA';
            $venta->tipo_operacion = 'VENTA_INTERNA';
            $venta->forma_pago = 'CONTADO';
            $venta->total = $cita->monto_total;
            $venta->subtotal = round($venta->total / 1.18, 2);
            $venta->igv = round($venta->total - $venta->subtotal, 2);
            $venta->estado_sunat = 'PENDIENTE';
            $venta->estado = 'COMPLETADA';
            $venta->usuario_id = $usuario->id;
            $venta->observaciones = 'Generado automáticamente por Reserva Web. Cita ID: ' . $cita->id;
            $venta->save();

            // 2. Detalle de la Venta
            // Usar el servicio vinculado a la cita, o el fallback por defecto (ID 3 o búsqueda)
            $articulo = Articulo::find($cita->servicio_id) ?? Articulo::find(3) ?? Articulo::where('nombre', 'like', '%Consulta%')->first();
            
            if ($articulo) {
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'articulo_id' => $articulo->id,
                    'cantidad' => 1,
                    'precio_unitario' => $venta->total,
                    'total' => $venta->total,
                    'subtotal' => $venta->subtotal,
                    'igv' => $venta->igv,
                ]);
            }

            // 3. Movimiento de Caja
            \App\Models\MovimientoCaja::create([
                'caja_id' => $venta->caja_id,
                'tipo' => 'INGRESO',
                'monto' => $venta->total,
                'moneda' => 'PEN',
                'descripcion' => 'Pago Reserva Web ' . $venta->serie . '-' . $venta->numero,
                'metodo_pago' => 'TARJETA',
                'usuario_id' => $venta->usuario_id,
                'estado' => 'CONFIRMADO',
                'tipo_cambio' => 1.00
            ]);

            DB::commit();
            Log::info("Venta automática {$venta->serie}-{$venta->numero} creada para cita {$cita->id}");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al registrar venta automática para cita {$cita->id}: " . $e->getMessage());
        }
    }

    /**
     * Permite descargar el comprobante de la cita.
     */
    public function descargarComprobante(Cita $cita)
    {
        // Buscar la venta asociada por observaciones (Cita ID)
        $venta = Venta::where('observaciones', 'like', '%' . $cita->id . '%')
            ->first();

        if (!$venta) {
            return back()->with('error', 'El comprobante aún está en proceso de generación. Por favor, espere unos segundos e intente nuevamente.');
        }

        try {
            $venta->load(['cliente', 'paciente', 'sucursal', 'detalles.articulo', 'usuario']);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('ventas.ventas.pdf', ['venta' => $venta]);
            
            return $pdf->download('comprobante-' . $venta->serie . '-' . $venta->numero . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error al generar PDF de comprobante: ' . $e->getMessage());
            return back()->with('error', 'Hubo un problema al generar el archivo PDF. Si el problema persiste, contacte a soporte.');
        }
    }
}
