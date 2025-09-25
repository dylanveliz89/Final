<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    

    public function index()
    {
        if (!auth()->user()->can('ver_roles')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permiso para ver permisos');
        }
        
        $permissions = Permission::all();
        return view('permissions.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('crear_roles')) {
            return redirect()->route('permissions.index')->with('error', 'No tienes permiso para crear permisos');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        Permission::create(['name' => $validated['name']]);
        
        return redirect()->route('permissions.index')->with('success', 'Permiso creado correctamente');
    }
    public function update(Request $request, Permission $permission)
    {
        if (!auth()->user()->can('editar_roles')) {
            return redirect()->route('permissions.index')->with('error', 'No tienes permiso para editar permisos');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ]);

        $permission->name = $validated['name'];
        $permission->save();

        return redirect()->route('permissions.index')->with('success', 'Permiso actualizado correctamente');
    }

    public function destroy(Permission $permission)
    {
        if (!auth()->user()->can('eliminar_roles')) {
            return redirect()->route('permissions.index')->with('error', 'No tienes permiso para eliminar permisos');
        }
        
        // Verificar si el permiso está siendo usado por algún rol
        if ($permission->roles()->count() > 0) {
            return redirect()->route('permissions.index')
                ->with('error', 'No se puede eliminar este permiso porque está asignado a uno o más roles');
        }
        
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permiso eliminado correctamente');
    }
}