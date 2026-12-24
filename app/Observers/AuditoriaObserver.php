<?php

namespace App\Observers;

use App\Models\Auditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

class AuditoriaObserver
{
    /**
     * Registrar una entrada de auditoría cuando se crea un modelo.
     */
    public function created(Model $model): void
    {
        $this->registrar('CREADO', $model, null, $model->getAttributes());
    }

    /**
     * Registrar una entrada de auditoría cuando se actualiza un modelo.
     */
    public function updated(Model $model): void
    {
        $this->registrar('ACTUALIZADO', $model, $model->getOriginal(), $model->getChanges());
    }

    /**
     * Registrar una entrada de auditoría cuando se elimina un modelo.
     */
    public function deleted(Model $model): void
    {
        $this->registrar('ELIMINADO', $model, $model->getAttributes(), null);
    }

    /**
     * Método privado para centralizar el registro en la tabla auditorias.
     */
    private function registrar(string $evento, Model $model, ?array $valoresViejos, ?array $valoresNuevos): void
    {
        // Evitar registrar la propia auditoría para prevenir bucles infinitos
        if ($model instanceof Auditoria) {
            return;
        }

        try {
            Auditoria::create([
                'user_id'       => Auth::id(),
                'evento'        => $evento,
                'tabla'         => $model->getTable(),
                'valores_viejos' => $valoresViejos,
                'valores_nuevos' => $valoresNuevos,
                'ip_address'    => Request::ip(),
                'user_agent'    => Request::userAgent(),
                'url'           => Request::fullUrl(),
            ]);
        } catch (\Exception $e) {
            // Silenciar errores de auditoría para no interrumpir el flujo principal
            Log::warning('Error al registrar auditoria: ' . $e->getMessage());
        }
    }
}
