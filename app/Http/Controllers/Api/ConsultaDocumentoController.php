<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ConsultaDocumentoService;
use Illuminate\Http\Request;

class ConsultaDocumentoController extends Controller
{
    protected $consultaService;

    public function __construct(ConsultaDocumentoService $consultaService)
    {
        $this->consultaService = $consultaService;
    }

    public function consultar(Request $request)
    {
        $tipo = $request->get('tipo'); // DNI o RUC
        $numero = $request->get('numero');

        if (empty($numero)) {
            return response()->json(['success' => false, 'message' => 'El número es requerido.']);
        }

        if ($tipo === 'DNI') {
            if (strlen($numero) !== 8) {
                return response()->json(['success' => false, 'message' => 'El DNI debe tener 8 dígitos.']);
            }
            return response()->json($this->consultaService->consultarDni($numero));
        } elseif ($tipo === 'RUC') {
            if (strlen($numero) !== 11) {
                return response()->json(['success' => false, 'message' => 'El RUC debe tener 11 dígitos.']);
            }
            return response()->json($this->consultaService->consultarRuc($numero));
        }

        return response()->json(['success' => false, 'message' => 'Tipo de documento no soportado.']);
    }
}
