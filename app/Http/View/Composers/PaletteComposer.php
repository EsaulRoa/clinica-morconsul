<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class PaletteComposer
{
    public function compose(View $view)
    {
        $paletteName = 'clinica-azul';
        
        if (Auth::check()) {
            $user = Auth::user();
            
            // Verificamos todos los roles del usuario por si tiene más de uno
            $user->load('roles');
            
            foreach ($user->roles as $role) {
                if (!empty($role->color_palette) && $role->color_palette !== 'clinica-azul') {
                    $paletteName = $role->color_palette;
                    break;
                }
            }
        }

        $palettes = config('palettes', []);
        $palette = $palettes[$paletteName] ?? $palettes['clinica-azul'];

        $view->with('themePalette', $palette);
    }
}
