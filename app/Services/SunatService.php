<?php

namespace App\Services;

use App\Models\Venta;
use App\Models\EmpresaSunat;
use App\Models\ComprobanteSunat;
use Greenter\Model\Client\Client;
use Greenter\Model\Company\Company;
use Greenter\Model\Company\Address;
use Greenter\Model\Sale\FormaPago\FormaPagoContado;
use Greenter\Model\Sale\FormaPago\FormaPagoCredito;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use Greenter\See;
use Greenter\Ws\Reader\XmlReader;
use Illuminate\Support\Facades\Storage;
use Exception;

class SunatService
{
    private $see;
    private $empresaSunat;

    public function __construct()
    {
        $this->empresaSunat = EmpresaSunat::where('activo', true)->first();
        
        if (!$this->empresaSunat) {
            throw new Exception('No hay configuración de SUNAT activa.');
        }

        $this->see = new See();
        $this->see->setService($this->empresaSunat->entorno === 'produccion' 
            ? See::SERVICE_PRODUCTION 
            : See::SERVICE_BETA);
        
        $this->see->setCertificate(Storage::get($this->empresaSunat->certificado_path));
        
        $this->see->setClaveSOL(
            $this->empresaSunat->ruc, 
            $this->empresaSunat->usuario_sol, 
            $this->empresaSunat->clave_sol
        );

        if ($this->empresaSunat->client_id && $this->empresaSunat->client_secret) {
            $this->see->setApiConfig([
                'client_id' => $this->empresaSunat->client_id,
                'client_secret' => $this->empresaSunat->client_secret,
            ]);
        }
    }

    public function emitirVenta(Venta $venta)
    {
        $invoice = $this->createInvoice($venta);

        $result = $this->see->send($invoice);

        $comprobanteData = [
            'venta_id' => $venta->id,
            'xml_enviado' => $this->see->getFactory()->getLastXml(),
        ];

        if (!$result->isSuccess()) {
            $comprobanteData['estado'] = 'RECHAZADO';
            $comprobanteData['codigo_respuesta'] = $result->getError()->getCode();
            $comprobanteData['mensaje_respuesta'] = $result->getError()->getMessage();
            
            ComprobanteSunat::updateOrCreate(['venta_id' => $venta->id], $comprobanteData);
            
            return [
                'success' => false,
                'message' => 'Error SUNAT: ' . $result->getError()->getMessage()
            ];
        }

        $cdr = $result->getCdrResponse();
        $comprobanteData['estado'] = 'ACEPTADO';
        $comprobanteData['codigo_respuesta'] = $cdr->getCode();
        $comprobanteData['mensaje_respuesta'] = $cdr->getDescription();
        $comprobanteData['cdr_respuesta'] = $result->getCdrZip();
        $comprobanteData['hash_cpe'] = $this->getHash($comprobanteData['xml_enviado']);
        
        ComprobanteSunat::updateOrCreate(['venta_id' => $venta->id], $comprobanteData);

        return [
            'success' => true,
            'message' => 'Comprobante aceptado por SUNAT: ' . $cdr->getDescription(),
            'hash' => $comprobanteData['hash_cpe']
        ];
    }

    private function createInvoice(Venta $venta)
    {
        $client = new Client();
        $tipoDocCliente = $this->mapTipoDocumentoPersona($venta->cliente->documento_tipo);
        $client->setTipoDoc($tipoDocCliente)
               ->setNumDoc($venta->cliente->documento_numero)
               ->setRznSocial($venta->cliente->razon_social ?: $venta->cliente->nombre_completo);

        $address = new Address();
        $address->setDireccion($venta->sucursal->direccion ?? 'DIRECCION EMPRESA');

        $company = new Company();
        $company->setRuc($this->empresaSunat->ruc)
                ->setRazonSocial($this->empresaSunat->razon_social)
                ->setNombreComercial($this->empresaSunat->nombre_comercial)
                ->setAddress($address);

        $invoice = new Invoice();
        
        if ($venta->tipo_documento === 'FACTURA') {
            $tipoCPE = '01';
        } elseif ($venta->tipo_documento === 'BOLETA') {
            $tipoCPE = '03';
        } else {
            throw new Exception('El tipo de documento ' . $venta->tipo_documento . ' no es compatible con el envío a SUNAT.');
        }
        
        $invoice->setUblVersion('2.1')
                ->setTipoOperacion('0101') // Venta interna
                ->setTipoDoc($tipoCPE)
                ->setSerie($venta->serie)
                ->setCorrelativo($venta->numero)
                ->setFechaEmision(new \DateTime($venta->fecha_emision . ' ' . $venta->hora_emision))
                ->setTipoMoneda('PEN')
                ->setCompany($company)
                ->setClient($client)
                ->setMtoOperGravadas($venta->subtotal)
                ->setMtoIGV($venta->igv)
                ->setTotalImpuestos($venta->igv)
                ->setValorVenta($venta->subtotal)
                ->setSubTotal($venta->total)
                ->setMtoImpVenta($venta->total);

        // Forma de Pago
        if ($venta->forma_pago === 'CONTADO') {
            $invoice->setFormaPago(new FormaPagoContado());
        } else {
            $invoice->setFormaPago(new FormaPagoCredito());
            // Aquí se debería agregar las cuotas si el sistema lo maneja
        }

        $items = [];
        foreach ($venta->detalles as $detalle) {
            $item = new SaleDetail();
            $item->setCodProducto($detalle->articulo_id)
                 ->setUnidad('NIU') // Unidad de medida estándar
                 ->setCantidad($detalle->cantidad)
                 ->setDescripcion($detalle->articulo->nombre)
                 ->setMtoBaseIgv($detalle->subtotal)
                 ->setPorcentajeIgv(18.00)
                 ->setIgv($detalle->igv)
                 ->setTipAfeIgv('10') // Gravado - Operación Onerosa
                 ->setTotalImpuestos($detalle->igv)
                 ->setMtoValorUnitario(round($detalle->precio_unitario / 1.18, 10))
                 ->setMtoPrecioUnitario($detalle->precio_unitario)
                 ->setMtoValorVenta($detalle->subtotal);
            
            $items[] = $item;
        }

        $invoice->setDetails($items);

        $legend = new Legend();
        $legend->setCode('1000')
               ->setValue($this->convertirMontoALetras($venta->total));

        $invoice->setLegends([$legend]);

        return $invoice;
    }

    private function mapTipoDocumentoPersona($tipo)
    {
        switch ($tipo) {
            case 'DNI': return '1';
            case 'RUC': return '6';
            case 'PASAPORTE': return '7';
            case 'CE': return '4';
            default: return '0'; // DOC.TRIB.NO.DOM.SIN.RUC
        }
    }

    private function getHash($xml)
    {
        $reader = new XmlReader();
        return $reader->getHash($xml);
    }

    private function convertirMontoALetras($monto)
    {
        $formatter = new \NumberFormatter("es", \NumberFormatter::SPELLOUT);
        $entero = floor($monto);
        $decimal = round(($monto - $entero) * 100);
        $letras = strtoupper($formatter->format($entero));
        return "SON $letras Y $decimal/100 SOLES";
    }
}
