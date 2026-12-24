<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ConsultaDocumentoService
{
    protected $token;
    protected $provider;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = trim(config('services.apis_net_pe.token'), " \t\n\r\0\x0B\"'");
        $this->provider = env('API_PROVIDER', 'apis');
        
        if ($this->provider === 'decolecta') {
            $this->baseUrl = 'https://api.decolecta.com';
        } else {
            $this->baseUrl = 'https://api.apis.net.pe/v2';
        }
    }

    public function consultarDni($dni)
    {
        if (empty($this->token)) return ['success' => false, 'message' => 'Token no configurado'];

        try {
            if ($this->provider === 'decolecta') {
                $response = $this->makeRequest("{$this->baseUrl}/api/dni/{$dni}");
                if ($response->status() === 404) {
                    $response = $this->makeRequest("{$this->baseUrl}/api/reniec/dni/{$dni}");
                }
            } else {
                $response = $this->makeRequest("{$this->baseUrl}/reniec/dni", ['numero' => $dni]);
            }

            if ($response->successful()) {
                $json = $response->json();
                // Decolecta pone todo dentro de ['data']
                $data = $json['data'] ?? $json;
                
                return [
                    'success' => true,
                    'data' => [
                        'nombres' => $data['nombres'] ?? ($data['nombre'] ?? ''),
                        'apellidoPaterno' => $data['apellido_paterno'] ?? ($data['apellidoPaterno'] ?? ($data['paterno'] ?? '')),
                        'apellidoMaterno' => $data['apellido_materno'] ?? ($data['apellidoMaterno'] ?? ($data['materno'] ?? '')),
                        'direccion' => $data['direccion'] ?? '',
                    ]
                ];
            }

            Log::error("API Error [{$this->provider}]: " . $response->status() . " - " . $response->body());
            return ['success' => false, 'message' => "Error en la consulta (Status: " . $response->status() . ")"];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()];
        }
    }

    public function consultarRuc($ruc)
    {
        if (empty($this->token)) return ['success' => false, 'message' => 'Token no configurado'];

        try {
            if ($this->provider === 'decolecta') {
                $response = $this->makeRequest("{$this->baseUrl}/api/ruc/{$ruc}");
                if ($response->status() === 404) $response = $this->makeRequest("{$this->baseUrl}/api/sunat/ruc/{$ruc}");
            } else {
                $response = $this->makeRequest("{$this->baseUrl}/sunat/ruc", ['numero' => $ruc]);
            }

            if ($response->successful()) {
                $json = $response->json();
                $data = $json['data'] ?? $json;
                return [
                    'success' => true,
                    'data' => [
                        'razonSocial' => $data['razon_social'] ?? ($data['razonSocial'] ?? ($data['nombre_o_razon_social'] ?? '')),
                        'direccion' => $data['direccion'] ?? '',
                    ]
                ];
            }
            return ['success' => false, 'message' => 'Error consultando RUC'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error de conexión.'];
        }
    }

    private function makeRequest($url, $params = [])
    {
        return Http::withToken($this->token)
            ->withHeaders(['Accept' => 'application/json'])
            ->timeout(10)
            ->get($url, $params);
    }
}
