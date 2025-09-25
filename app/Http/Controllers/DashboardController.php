<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DashboardController extends Controller
{
    /**
     * Constructor - Aplicar middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar el dashboard principal
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        // Estadísticas para el dashboard
        $stats = [
            'usuarios' => User::count(),
            'roles' => Role::count(),
            'permisos' => Permission::count(),
            'hora_actual' => now()->format('H:i'),
            'fecha_actual' => now()->format('d/m/Y'),
        ];
        
        return view('dashboard', compact('stats', 'user'));
    }

    /**
     * Mostrar perfil del usuario
     * 
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }
}
