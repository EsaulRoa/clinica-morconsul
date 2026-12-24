<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permiso;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $this->authorize('roles.index');
        $roles = Role::all();
        return view('sistema.roles.index', compact('roles'));
    }

    public function create()
    {
        $this->authorize('roles.create');
        $permisos = Permiso::all()->groupBy('modulo');
        $palettes = config('palettes');
        return view('sistema.roles.create', compact('permisos', 'palettes'));
    }

    public function store(Request $request)
    {
        $this->authorize('roles.create');
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'permisos' => 'nullable|array',
            'color_palette' => 'required|string|in:'.implode(',', array_keys(config('palettes'))),
        ]);

        $role = Role::create([
            'nombre' => $request->nombre,
            'slug' => strtolower($request->nombre),
            'descripcion' => $request->descripcion,
            'color_palette' => $request->color_palette,
        ]);

        $role->permisos()->sync($request->permisos ?? []);

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    public function edit(Role $role)
    {
        $this->authorize('roles.edit');
        $permisos = Permiso::all()->groupBy('modulo');
        $rolePermisos = $role->permisos->pluck('id')->toArray();
        $palettes = config('palettes');
        return view('sistema.roles.edit', compact('role', 'permisos', 'rolePermisos', 'palettes'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorize('roles.edit');
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'permisos' => 'nullable|array',
            'color_palette' => 'required|string|in:'.implode(',', array_keys(config('palettes'))),
        ]);

        // Actualizamos los datos pero NO el slug. 
        // El slug es la identidad lógica y no debe cambiar tras la creación.
        $role->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'color_palette' => $request->color_palette,
        ]);

        $role->permisos()->sync($request->permisos ?? []);

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $role)
    {
        $this->authorize('roles.delete');
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
