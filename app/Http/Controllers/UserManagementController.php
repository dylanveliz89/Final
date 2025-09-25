<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Constructor - aplicar middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Mostrar la página principal de administración de usuarios
     */
    public function index()
    {
        // Verificar si el usuario tiene permiso para ver usuarios
        if (!auth()->user()->can('ver_usuarios')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permiso para acceder a esta página');
        }
        
        // Obtener usuarios, roles y permisos
        $users = User::with('roles')->get();
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        
        return view('admin.users.new-index', compact('users', 'roles', 'permissions'));
    }
    
    /**
     * Guardar un nuevo usuario
     */
    public function store(Request $request)
    {
        // Verificar si el usuario tiene permiso para crear usuarios
        if (!auth()->user()->can('crear_usuarios')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para crear usuarios']);
        }
        
        // Validar datos
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'roles' => 'array',
        ]);
        
        // Crear usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        // Asignar roles
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }
        
        return response()->json([
            'success' => true, 
            'message' => 'Usuario creado correctamente',
            'user' => $user->load('roles')
        ]);
    }
    
    /**
     * Obtener datos de un usuario para editar
     */
    public function edit(User $user)
    {
        // Verificar si el usuario tiene permiso para ver usuarios
        if (!auth()->user()->can('ver_usuarios')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para ver usuarios']);
        }
        
        // Obtener roles del usuario
        $userRoles = $user->roles->pluck('name')->toArray();
        
        return response()->json([
            'success' => true,
            'user' => $user,
            'userRoles' => $userRoles
        ]);
    }
    
    /**
     * Actualizar un usuario
     */
    public function update(Request $request, User $user)
    {
        // Verificar si el usuario tiene permiso para editar usuarios
        if (!auth()->user()->can('editar_usuarios')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para editar usuarios']);
        }
        
        // Validar datos
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'roles' => 'array',
        ]);
        
        // Actualizar usuario
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        // Actualizar roles
        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }
        
        return response()->json([
            'success' => true, 
            'message' => 'Usuario actualizado correctamente',
            'user' => $user->load('roles')
        ]);
    }
    
    /**
     * Eliminar un usuario
     */
    public function destroy(User $user)
    {
        // Verificar si el usuario tiene permiso para eliminar usuarios
        if (!auth()->user()->can('eliminar_usuarios')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para eliminar usuarios']);
        }
        
        // No permitir eliminar al propio usuario
        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'No puedes eliminar tu propio usuario']);
        }
        
        // Eliminar usuario
        $user->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Usuario eliminado correctamente'
        ]);
    }
    
    /**
     * Mostrar la página de administración de roles
     */
    public function roles()
    {
        // Verificar si el usuario tiene permiso para ver roles
        if (!auth()->user()->can('ver_roles')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permiso para acceder a esta página');
        }
        
        // Obtener roles y permisos
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        
        return view('admin.roles.new-index', compact('roles', 'permissions'));
    }
    
    /**
     * Guardar un nuevo rol
     */
    public function storeRole(Request $request)
    {
        // Verificar si el usuario tiene permiso para crear roles
        if (!auth()->user()->can('crear_roles')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para crear roles']);
        }
        
        // Validar datos
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array',
        ]);
        
        // Crear rol
        $role = Role::create(['name' => $request->name]);
        
        // Asignar permisos
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        return response()->json([
            'success' => true, 
            'message' => 'Rol creado correctamente',
            'role' => $role->load('permissions')
        ]);
    }
    
    /**
     * Obtener datos de un rol para editar
     */
    public function editRole(Role $role)
    {
        // Verificar si el usuario tiene permiso para ver roles
        if (!auth()->user()->can('ver_roles')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para ver roles']);
        }
        
        // Obtener permisos del rol
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        
        return response()->json([
            'success' => true,
            'role' => $role,
            'rolePermissions' => $rolePermissions
        ]);
    }
    
    /**
     * Actualizar un rol
     */
    public function updateRole(Request $request, Role $role)
    {
        // Verificar si el usuario tiene permiso para editar roles
        if (!auth()->user()->can('editar_roles')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para editar roles']);
        }
        
        // Validar datos
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);
        
        // Actualizar rol
        $role->name = $request->name;
        $role->save();
        
        // Actualizar permisos
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        return response()->json([
            'success' => true, 
            'message' => 'Rol actualizado correctamente',
            'role' => $role->load('permissions')
        ]);
    }
    
    /**
     * Eliminar un rol
     */
    public function destroyRole(Role $role)
    {
        // Verificar si el usuario tiene permiso para eliminar roles
        if (!auth()->user()->can('eliminar_roles')) {
            return response()->json(['success' => false, 'message' => 'No tienes permiso para eliminar roles']);
        }
        
        // No permitir eliminar roles con usuarios asignados
        $usersCount = User::role($role->name)->count();
        if ($usersCount > 0) {
            return response()->json([
                'success' => false, 
                'message' => 'No se puede eliminar este rol porque tiene usuarios asignados'
            ]);
        }
        
        // Eliminar rol
        $role->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Rol eliminado correctamente'
        ]);
    }
}