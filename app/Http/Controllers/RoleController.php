<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Constructor - aplicar middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the roles.
     */
    public function index()
    {
        if (!auth()->user()->can('ver_roles')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permiso para ver roles');
        }
        
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('roles.index', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        if (!auth()->user()->can('crear_roles')) {
            return redirect()->route('roles.index')->with('error', 'No tienes permiso para crear roles');
        }
        
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('crear_roles')) {
            return redirect()->route('roles.index')->with('error', 'No tienes permiso para crear roles');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create(['name' => $validated['name']]);
        
        if ($request->has('permissions')) {
            // Buscar los permisos por ID y obtener una colección de objetos Permission
            $selectedPermissions = Permission::whereIn('id', $request->permissions)->get();
            // Asignar los permisos al rol
            $role->syncPermissions($selectedPermissions);
        }

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        if (!auth()->user()->can('editar_roles')) {
            return redirect()->route('roles.index')->with('error', 'No tienes permiso para editar roles');
        }
        
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
        if (!auth()->user()->can('editar_roles')) {
            return redirect()->route('roles.index')->with('error', 'No tienes permiso para editar roles');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        $role->name = $validated['name'];
        $role->save();
        
        if ($request->has('permissions')) {
            // Buscar los permisos por ID y obtener una colección de objetos Permission
            $selectedPermissions = Permission::whereIn('id', $request->permissions)->get();
            // Asignar los permisos al rol
            $role->syncPermissions($selectedPermissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        if (!auth()->user()->can('eliminar_roles')) {
            return redirect()->route('roles.index')->with('error', 'No tienes permiso para eliminar roles');
        }
        
        // Verificar que no haya usuarios con este rol
        if ($role->users->count() > 0) {
            return redirect()->route('roles.index')->with('error', 'No se puede eliminar este rol porque tiene usuarios asignados');
        }
        
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente');
    }
}