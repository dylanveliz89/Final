<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Constructor - aplicar middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        if (!auth()->user()->can('ver_usuarios')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permiso para ver usuarios');
        }
        
        $users = User::all();
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('crear_usuarios')) {
            return redirect()->route('users.index')->with('error', 'No tienes permiso para crear usuarios');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'roles' => 'nullable|array',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->has('roles')) {
            // Buscar los roles por ID y obtener una colección de objetos Role
            $selectedRoles = Role::whereIn('id', $request->roles)->get();
            // Asignar los roles al usuario usando sus nombres
            $user->syncRoles($selectedRoles);
        }

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        if (!auth()->user()->can('crear_usuarios')) {
            return redirect()->route('users.index')->with('error', 'No tienes permiso para crear usuarios');
        }
        
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        if (!auth()->user()->can('editar_usuarios')) {
            return redirect()->route('users.index')->with('error', 'No tienes permiso para editar usuarios');
        }
        
        $roles = Role::all();
        $userRoles = $user->roles->pluck('id')->toArray();
        return view('users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        if (!auth()->user()->can('editar_usuarios')) {
            return redirect()->route('users.index')->with('error', 'No tienes permiso para editar usuarios');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'roles' => 'nullable|array',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($request->has('roles')) {
            // Buscar los roles por ID y obtener una colección de objetos Role
            $selectedRoles = Role::whereIn('id', $request->roles)->get();
            // Sincronizar los roles del usuario
            $user->syncRoles($selectedRoles);
        } else {
            $user->syncRoles([]);
        }

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if (!auth()->user()->can('eliminar_usuarios')) {
            return redirect()->route('users.index')->with('error', 'No tienes permiso para eliminar usuarios');
        }
        
        // No permitir que se elimine a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'No puedes eliminar tu propio usuario');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente');
    }
}