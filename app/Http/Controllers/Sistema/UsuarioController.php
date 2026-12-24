<?php

namespace App\Http\Controllers\Sistema;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('usuarios.index');
        $query = User::with(['roles', 'sucursal']);

        // Filtro por búsqueda (Nombre o Email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtro por Rol
        if ($request->filled('role_id')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('roles.id', $request->role_id);
            });
        }

        $usuarios = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('sistema.usuarios.index', compact('usuarios', 'roles'));
    }

    public function create()
    {
        $this->authorize('usuarios.create');
        $roles = Role::all();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        return view('sistema.usuarios.create', compact('roles', 'sucursales'));
    }

    public function store(Request $request)
    {
        $this->authorize('usuarios.create');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'nullable|exists:roles,id',
            'sucursal_id' => 'nullable|exists:sucursales,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $roleId = $validated['role_id'] ?? null;
        unset($validated['role_id']);

        $user = User::create($validated);

        if ($roleId) {
            $user->roles()->attach($roleId);
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        $this->authorize('usuarios.edit');
        $roles = Role::all();
        $sucursales = \App\Models\Sucursal::where('activo', true)->get();
        $userRole = $usuario->roles->first();
        $usuario->role_id = $userRole ? $userRole->id : null;
        
        return view('sistema.usuarios.edit', compact('usuario', 'roles', 'sucursales'));
    }

    public function update(Request $request, User $usuario)
    {
        $this->authorize('usuarios.edit');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'nullable|exists:roles,id',
            'sucursal_id' => 'nullable|exists:sucursales,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $roleId = $validated['role_id'] ?? null;
        unset($validated['role_id']);

        $usuario->update($validated);

        if ($roleId) {
            $usuario->roles()->sync([$roleId]);
        } else {
            $usuario->roles()->detach();
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        $this->authorize('usuarios.delete');
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
