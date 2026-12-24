<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/nuestros-medicos', [LandingController::class, 'staff'])->name('landing.staff');
Route::get('/p/{slug}', [\App\Http\Controllers\CMSController::class, 'showPublic'])->name('cms.show_public');

// Reserva de Citas (Público)
Route::get('reservar-cita', [\App\Http\Controllers\ReservaPublicaController::class, 'index'])->name('reserva.index');
Route::get('api/medicos-por-especialidad', [\App\Http\Controllers\ReservaPublicaController::class, 'getMedicos'])->name('api.reserva.medicos');
Route::get('api/disponibilidad-medico', [\App\Http\Controllers\ReservaPublicaController::class, 'getDisponibilidad'])->name('api.reserva.disponibilidad');
Route::post('reservar-cita', [\App\Http\Controllers\ReservaPublicaController::class, 'store'])->name('reserva.store');

// Rutas de Retorno y Simulación de Mercado Pago
Route::get('reservar-cita/payment/simulate/{cita}', [\App\Http\Controllers\ReservaPublicaController::class, 'simulatePayment'])->name('reserva.payment_simulate');
Route::get('reservar-cita/payment/success/{cita}', [\App\Http\Controllers\ReservaPublicaController::class, 'paymentSuccess'])->name('reserva.payment_success');
Route::get('reservar-cita/payment/pending/{cita}', [\App\Http\Controllers\ReservaPublicaController::class, 'paymentPending'])->name('reserva.payment_pending');
Route::get('reservar-cita/payment/failure/{cita}', [\App\Http\Controllers\ReservaPublicaController::class, 'paymentFailure'])->name('reserva.payment_failure');
Route::get('reservar-cita/comprobante/{cita}', [\App\Http\Controllers\ReservaPublicaController::class, 'descargarComprobante'])->name('reserva.comprobante');
Route::post('reservar-cita/payment/webhook', [\App\Http\Controllers\ReservaPublicaController::class, 'webhook'])->name('reserva.webhook');
Route::get('public/ticket/{token}', [\App\Http\Controllers\Medico\CitaController::class, 'downloadTicketPublic'])->name('citas.ticket.public');

// Libro de Reclamaciones (Público)
Route::get('libro-de-reclamaciones/crear', [\App\Http\Controllers\Sistema\LibroReclamacionController::class, 'create'])->name('libro-reclamaciones.create');
Route::post('libro-de-reclamaciones/crear', [\App\Http\Controllers\Sistema\LibroReclamacionController::class, 'store'])->name('libro-reclamaciones.store');

Route::get('/home', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Procesamiento de QR (Cámara)
    Route::post('/api/qr/process', [DashboardController::class, 'processQR'])->name('api.qr.process');

    // ============================================
    // MAESTROS Y GESTION (DINÁMICO POR PERMISOS)
    // ============================================
    
    // Personas (Pacientes, Médicos, etc.)
    Route::post('personas/quick-store', [\App\Http\Controllers\Maestro\PersonaController::class, 'storeQuick'])->name('personas.quick-store');
    Route::resource('personas', \App\Http\Controllers\Maestro\PersonaController::class);
    
    // Otros Maestros
    Route::resource('articulos', \App\Http\Controllers\Maestro\ArticuloController::class);
    Route::resource('sucursales', \App\Http\Controllers\Maestro\SucursalController::class);
    Route::get('anaqueles/print-tags', [\App\Http\Controllers\Maestro\AnaquelController::class, 'printTags'])->name('anaqueles.print-tags');
    Route::get('anaqueles/{anaquel}/print-tag', [\App\Http\Controllers\Maestro\AnaquelController::class, 'printSingleTag'])->name('anaqueles.print-tag');
    Route::get('api/anaqueles/{anaquel}/articulos', [\App\Http\Controllers\Maestro\AnaquelController::class, 'getArticulos'])->name('api.anaqueles.articulos');
    Route::post('api/articulos/{articulo}/update-stock', [\App\Http\Controllers\Maestro\AnaquelController::class, 'updateStock'])->name('api.articulos.update-stock');
    Route::resource('anaqueles', \App\Http\Controllers\Maestro\AnaquelController::class)->parameters([
        'anaqueles' => 'anaquel'
    ]);

    // Personal (Médicos, Proveedores, Enfermeras, Secretarias, Personal Varios)
    Route::get('personal/{tipo}', [\App\Http\Controllers\Maestro\PersonalController::class, 'index'])->name('personal.index');
    Route::get('personal/{tipo}/create', [\App\Http\Controllers\Maestro\PersonalController::class, 'create'])->name('personal.create');
    Route::post('personal/{tipo}', [\App\Http\Controllers\Maestro\PersonalController::class, 'store'])->name('personal.store');
    Route::get('personal/{tipo}/{persona}/edit', [\App\Http\Controllers\Maestro\PersonalController::class, 'edit'])->name('personal.edit');
    Route::put('personal/{tipo}/{persona}', [\App\Http\Controllers\Maestro\PersonalController::class, 'update'])->name('personal.update');
    Route::delete('personal/{tipo}/{persona}', [\App\Http\Controllers\Maestro\PersonalController::class, 'destroy'])->name('personal.destroy');

    // Auxiliares
    Route::get('maestro/categorias', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'categoriasIndex'])->name('maestro.categorias.index');
    Route::post('maestro/categorias', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'categoriasStore'])->name('maestro.categorias.store');
    Route::get('maestro/marcas', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'marcasIndex'])->name('maestro.marcas.index');
    Route::post('maestro/marcas', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'marcasStore'])->name('maestro.marcas.store');
    Route::get('maestro/unidades', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'unidadesIndex'])->name('maestro.unidades.index');
    Route::post('maestro/unidades', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'unidadesStore'])->name('maestro.unidades.store');
    Route::get('maestro/especialidades', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'especialidadesIndex'])->name('maestro.especialidades.index');
    Route::post('maestro/especialidades', [\App\Http\Controllers\Maestro\MaestroAuxiliarController::class, 'especialidadesStore'])->name('maestro.especialidades.store');

    // ============================================
    // COMPRAS Y GASTOS
    // ============================================
    Route::get('ordenes-compra/{ordenes_compra}/pdf', [\App\Http\Controllers\Compras\OrdenCompraController::class, 'downloadPdf'])->name('ordenes-compra.pdf');
    Route::resource('ordenes-compra', \App\Http\Controllers\Compras\OrdenCompraController::class);
    Route::get('compras/{compra}/pdf', [\App\Http\Controllers\Compras\CompraController::class, 'downloadPdf'])->name('compras.pdf');
    Route::resource('compras', \App\Http\Controllers\Compras\CompraController::class);
    Route::resource('gastos', \App\Http\Controllers\Compras\GastoController::class);

    // ============================================
    // MÓDULO MÉDICO
    // ============================================
    Route::get('recetas/{receta}/pdf', [\App\Http\Controllers\Medico\RecetaController::class, 'downloadPdf'])->name('recetas.pdf');
    Route::get('pacientes/{paciente}/expediente', [\App\Http\Controllers\Medico\HistoriaClinicaController::class, 'expediente'])->name('pacientes.expediente');
    
    // Citas
    Route::get('citas/calendar', [\App\Http\Controllers\Medico\CitaController::class, 'calendar'])->name('citas.calendar');
    Route::get('citas/events', [\App\Http\Controllers\Medico\CitaController::class, 'events'])->name('citas.events');
    Route::get('citas/{cita}/ticket', [\App\Http\Controllers\Medico\CitaController::class, 'downloadTicket'])->name('citas.ticket');
    Route::patch('citas/{cita}/status', [\App\Http\Controllers\Medico\CitaController::class, 'updateStatus'])->name('citas.update-status');
    Route::post('citas/marcar-asistencia-qr', [\App\Http\Controllers\Medico\CitaController::class, 'marcarAsistenciaQr'])->name('citas.marcar-asistencia-qr');
    Route::resource('citas', \App\Http\Controllers\Medico\CitaController::class);

    Route::resource('historias-base', \App\Http\Controllers\Medico\HistoriaClinicaBaseController::class);
    Route::resource('historias', \App\Http\Controllers\Medico\HistoriaClinicaController::class);
    Route::resource('recetas', \App\Http\Controllers\Medico\RecetaController::class);

    // Clínica, Lab y Eco
    Route::resource('laboratorio', \App\Http\Controllers\Medico\LaboratorioController::class);
    Route::post('laboratorio/{id}/resultados', [\App\Http\Controllers\Medico\LaboratorioController::class, 'registrarResultados'])->name('laboratorio.resultados');
    Route::resource('ecografias', \App\Http\Controllers\Medico\ImagingController::class);
    Route::resource('hospitalizacion', \App\Http\Controllers\Medico\HospitalizacionController::class);
    Route::post('hospitalizacion/{id}/alta', [\App\Http\Controllers\Medico\HospitalizacionController::class, 'alta'])->name('hospitalizacion.alta');

    // ============================================
    // FINANZAS Y CAJA
    // ============================================
    Route::post('cajas/{caja}/abrir', [\App\Http\Controllers\Caja\CajaController::class, 'abrir'])->name('cajas.abrir');
    Route::post('cajas/{caja}/cerrar', [\App\Http\Controllers\Caja\CajaController::class, 'cerrar'])->name('cajas.cerrar');
    Route::resource('cajas', \App\Http\Controllers\Caja\CajaController::class);
    Route::resource('movimientos-caja', \App\Http\Controllers\Caja\MovimientoController::class);
    Route::resource('bancos', \App\Http\Controllers\Caja\BancoController::class);
    Route::resource('cuentas', \App\Http\Controllers\Caja\CuentaController::class);
    Route::resource('comisiones', \App\Http\Controllers\Medico\ComisionController::class);
    Route::post('comisiones/{id}/pagar', [\App\Http\Controllers\Medico\ComisionController::class, 'pagar'])->name('comisiones.pagar');

    // ============================================
    // VENTAS Y CREDITOS
    // ============================================
    Route::get('ventas/search-clientes', [\App\Http\Controllers\Ventas\VentaController::class, 'searchClientes'])->name('ventas.search-clientes');
    Route::get('ventas/{venta}/pdf', [\App\Http\Controllers\Ventas\VentaController::class, 'downloadPdf'])->name('ventas.pdf');
    Route::resource('ventas', \App\Http\Controllers\Ventas\VentaController::class);
    Route::resource('cotizaciones', \App\Http\Controllers\Ventas\CotizacionController::class);
    Route::resource('cuentas-cobrar', \App\Http\Controllers\Creditos\CuentaCobrarController::class);
    Route::post('cuentas-cobrar/{id}/amortizar', [\App\Http\Controllers\Creditos\CuentaCobrarController::class, 'amortizar'])->name('ventas.search-clientes');
    Route::resource('cuentas-pagar', \App\Http\Controllers\Creditos\CuentaPagarController::class);
    Route::post('cuentas-pagar/{id}/amortizar', [\App\Http\Controllers\Creditos\CuentaPagarController::class, 'amortizar'])->name('cuentas-pagar.amortizar');

    Route::resource('guias', \App\Http\Controllers\Ventas\GuiaController::class);
    Route::get('preventas', [\App\Http\Controllers\Ventas\PreVentaController::class, 'index'])->name('preventas.index');
    Route::get('preventas/create', [\App\Http\Controllers\Ventas\PreVentaController::class, 'create'])->name('preventas.create');
    Route::post('preventas', [\App\Http\Controllers\Ventas\PreVentaController::class, 'store'])->name('preventas.store');
    Route::get('preventas/ticket/{token}', [\App\Http\Controllers\Ventas\PreVentaController::class, 'ticket'])->name('preventas.ticket');
    Route::get('api/preventas/{token}', [\App\Http\Controllers\Ventas\PreVentaController::class, 'getPreVenta'])->name('api.preventas.show');
    Route::resource('notas', \App\Http\Controllers\Ventas\NotaController::class);
    
    // Letras
    Route::get('letras', [\App\Http\Controllers\Creditos\LetraController::class, 'index'])->name('letras.index');
    Route::get('letras/pagar/create', [\App\Http\Controllers\Creditos\LetraController::class, 'createPagar'])->name('letras.create-pagar');
    Route::post('letras/pagar', [\App\Http\Controllers\Creditos\LetraController::class, 'storePagar'])->name('letras.store-pagar');
    Route::get('letras/cobrar/create', [\App\Http\Controllers\Creditos\LetraController::class, 'createCobrar'])->name('letras.create-cobrar');
    Route::post('letras/cobrar', [\App\Http\Controllers\Creditos\LetraController::class, 'storeCobrar'])->name('letras.store-cobrar');
    Route::post('letras/alerta/{id}/leida', [\App\Http\Controllers\Creditos\LetraController::class, 'markAsRead'])->name('letras.alerta.leida');

    // ============================================
    // ALMACEN
    // ============================================
    Route::get('almacen/anaquel/{token}', [\App\Http\Controllers\Almacen\AlmacenController::class, 'showAnaquel'])->name('almacen.anaquel');
    Route::resource('stocks', \App\Http\Controllers\Almacen\StockController::class);
    Route::resource('traslados', \App\Http\Controllers\Almacen\TrasladoController::class);
    Route::resource('inventarios', \App\Http\Controllers\Almacen\InventarioController::class);
    Route::resource('ajustes', \App\Http\Controllers\Almacen\AjusteController::class);

    // ============================================
    // REPORTES Y CONFIGURACIÓN
    // ============================================
    Route::get('reportes', [\App\Http\Controllers\ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/productividad-medica', [\App\Http\Controllers\ReporteController::class, 'medicoProductivity'])->name('reportes.productividad-medica');
    Route::get('reportes/ventas', [\App\Http\Controllers\ReporteController::class, 'ventas'])->name('reportes.ventas');
    Route::get('reportes/cuentas-cobrar', [\App\Http\Controllers\ReporteController::class, 'cuentasCobrar'])->name('reportes.cuentas-cobrar');
    Route::get('reportes/stock', [\App\Http\Controllers\ReporteController::class, 'stock'])->name('reportes.stock');
    Route::get('reportes/citas-medicas', [\App\Http\Controllers\ReporteController::class, 'citasMedicas'])->name('reportes.citas-medicas');

    Route::get('reclamaciones', [\App\Http\Controllers\Sistema\LibroReclamacionController::class, 'index'])->name('reclamaciones.index');
    Route::get('reclamaciones/{reclamacion}', [\App\Http\Controllers\Sistema\LibroReclamacionController::class, 'show'])->name('reclamaciones.show');
    Route::post('reclamaciones/{reclamacion}/responder', [\App\Http\Controllers\Sistema\LibroReclamacionController::class, 'responder'])->name('reclamaciones.responder');

    Route::resource('cms', \App\Http\Controllers\CMSController::class);
    Route::get('facturacion', [\App\Http\Controllers\FacturacionController::class, 'index'])->name('facturacion.index');
    Route::get('facturacion/monitor', [\App\Http\Controllers\FacturacionController::class, 'monitor'])->name('facturacion.monitor');
    Route::get('facturacion/configuracion', [\App\Http\Controllers\FacturacionController::class, 'configuracion'])->name('facturacion.configuracion');
    Route::post('facturacion/configuracion', [\App\Http\Controllers\FacturacionController::class, 'updateConfiguracion'])->name('facturacion.configuracion.update');
    Route::post('facturacion/emitir/{venta_id}', [\App\Http\Controllers\FacturacionController::class, 'emitir'])->name('facturacion.emitir');

    Route::get('/api/search/pacientes', [\App\Http\Controllers\Api\PersonaSearchController::class, 'searchPacientes'])->name('api.search.pacientes');
    Route::get('/api/search/medicos', [\App\Http\Controllers\Api\PersonaSearchController::class, 'searchMedicos'])->name('api.search.medicos');
    Route::get('/api/articulos/find-barcode', [\App\Http\Controllers\Api\ArticuloSearchController::class, 'findByBarcode'])->name('api.articulos.find-barcode');
    Route::get('/api/citas/find-ticket', [\App\Http\Controllers\Medico\CitaController::class, 'findByTicket'])->name('api.citas.find-ticket');
    Route::get('/api/consulta-documento', [\App\Http\Controllers\Api\ConsultaDocumentoController::class, 'consultar'])->name('api.consulta-documento');

    Route::resource('usuarios', \App\Http\Controllers\Sistema\UsuarioController::class);
    Route::resource('roles', \App\Http\Controllers\Sistema\RoleController::class);
    Route::get('auditoria', [\App\Http\Controllers\Sistema\AuditoriaController::class, 'index'])->name('auditoria.index');
    Route::get('configuracion', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::put('configuracion', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'update'])->name('configuracion.update');
    Route::delete('configuracion/logo', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'deleteLogo'])->name('configuracion.delete-logo');
    Route::delete('configuracion/hero-imagen', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'deleteHeroImagen'])->name('configuracion.delete-hero-imagen');
    Route::delete('configuracion/login-imagen', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'deleteLoginImagen'])->name('configuracion.delete-login-imagen');
    Route::delete('configuracion/login-imagen-carrusel/{index}', [\App\Http\Controllers\Sistema\ConfiguracionController::class, 'deleteLoginImagenIndex'])->name('configuracion.delete-login-imagen-index');

    // Backups
    Route::get('backups', [\App\Http\Controllers\Sistema\BackupController::class, 'index'])->name('backups.index');
    Route::post('backups/create', [\App\Http\Controllers\Sistema\BackupController::class, 'create'])->name('backups.create');
    Route::get('backups/download/{file_name}', [\App\Http\Controllers\Sistema\BackupController::class, 'download'])->name('backups.download');
    Route::delete('backups/delete/{file_name}', [\App\Http\Controllers\Sistema\BackupController::class, 'destroy'])->name('backups.delete');

    // ============================================
    // RUTAS PARA PACIENTES (EXCLUSIVO)
    // ============================================
    Route::middleware('role:paciente')->group(function () {
        Route::post('paciente/switch-profile/{persona}', [\App\Http\Controllers\PacienteController::class, 'switchProfile'])->name('paciente.switch-profile');
        Route::get('mis-citas', [\App\Http\Controllers\PacienteController::class, 'misCitas'])->name('paciente.citas');
        Route::get('mis-recetas', [\App\Http\Controllers\PacienteController::class, 'misRecetas'])->name('paciente.recetas');
        Route::get('mis-recetas/{id}/pdf', [\App\Http\Controllers\PacienteController::class, 'descargarReceta'])->name('paciente.recetas.pdf');
        Route::get('mis-laboratorios', [\App\Http\Controllers\PacienteController::class, 'misLaboratorios'])->name('paciente.laboratorios');
        Route::get('mi-historia', [\App\Http\Controllers\PacienteController::class, 'miHistoria'])->name('paciente.historia');
    });

});

// Rutas de API Públicas (Protegidas por límite de intentos para evitar abusos)
Route::middleware('throttle:5,1')->group(function () {
    Route::get('/api/consulta-documento', [\App\Http\Controllers\Api\ConsultaDocumentoController::class, 'consultar'])->name('api.consulta-documento');
});

require __DIR__.'/auth.php';
