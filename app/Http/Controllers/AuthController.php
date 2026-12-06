<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Client;
use App\Models\Company;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //Para generar el form del login del usuario
    public function create(){
        return inertia('Auth/LoginPage');
    }

    //Para almacenar y validar la info del form
    public function store (Request $request) {
        if(!Auth::attempt($request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]), true)){
            throw ValidationException::withMessages([
                'email' => 'Datos incorrectos, inténtalo de nuevo.'
            ]);
        }
        $request->session()->regenerate();

        return redirect()->intended('/home');
    }

    //Destruye la sesión del usuario
    public function destroy(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /* Muestra la info de módulos del sistema */
    public function show(Request $request) {

        // ? Conteo de usuarios
        $totalUsers = User::withTrashed()->count();

        // ? Conteo de empresas
        $totalCompanies = Company::count();

        // ? Conteo de proyectos
        $totalProjects = Project::withTrashed()->count();

        // ? Conteo de clientes
        $totalClients = Client::count();

        // ? Conteo de equipos
        $totalTeams = Team::withTrashed()
        ->distinct('project_id') // ! evita contar id repetidos
        ->count('project_id'); // ! cuenta solo los diferentes

        // ? Conteo de actividades
        $totalActivities = Activity::withoutTrashed()->count();

        // * Conteo para graficos

        // ? Usuarios por rol
        // ? Actividades por estatus
        $activitiesByStatus = Activity::query()
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');


        // ? Proyectos por estatus

        return inertia('Home/HomePage', [
            'totalUsers' => $totalUsers,
            'totalCompanies' => $totalCompanies,
            'totalProjects' => $totalProjects,
            'totalClients' => $totalClients,
            'totalTeams' => $totalTeams,
            'totalActivities' => $totalActivities,
            'userName' => $request->user()->name,
            'stats' => [
                'disponibles' => $activitiesByStatus['Disponible'] ?? 0,
                'progreso' => $activitiesByStatus['En progreso'] ?? 0,
                'revision' => $activitiesByStatus['Revision'] ?? 0,
                'completadas' => $activitiesByStatus['Completado'] ?? 0,
            ]
        ]);
    }
}
