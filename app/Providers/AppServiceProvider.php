<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\PaletteComposer;

// Modelos clave a auditar
use App\Models\Cita;
use App\Models\HistoriaClinica;
use App\Models\HistoriaClinicaDetalle;
use App\Models\RecetaMedica;
use App\Models\Venta;
use App\Models\User;
use App\Observers\AuditoriaObserver;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', PaletteComposer::class);

        // Compartir páginas del CMS con el footer de la landing
        View::composer('landing.sections.footer', function ($view) {
            $view->with('cms_paginas_footer', \App\Models\CmsPagina::where('estado', 'PUBLICADO')->get(['titulo', 'slug']));
        });

        // --- LÓGICA DE PERMISOS DINÁMICOS ---
        // 1. Bypass para Super Admin (El administrador siempre tiene permiso de todo)
        Gate::before(function ($user, $ability) {
            return $user->hasRole('admin') ? true : null;
        });

        // 2. Definir permisos basados en el slug de la base de datos
        // Esto permite usar @can('personas.index') en cualquier parte del sistema
        Gate::after(function ($user, $ability, $result, $arguments) {
            if ($result === true) return true;
            return $user->hasPermission($ability);
        });

        // Registrar auditoría automática en los modelos más sensibles del sistema
        Cita::observe(AuditoriaObserver::class);
        HistoriaClinica::observe(AuditoriaObserver::class);
        HistoriaClinicaDetalle::observe(AuditoriaObserver::class);
        RecetaMedica::observe(AuditoriaObserver::class);
        Venta::observe(AuditoriaObserver::class);
        User::observe(AuditoriaObserver::class);
    }
}
