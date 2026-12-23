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
use Spatie\Permission\Models\Role;
use Spatie\Activitylog\Models\Activity as ActivityLog;
use Illuminate\Support\Carbon;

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

    $user = $request->user(); // ? Se obtiene el rol del usuario

    // ? Se declaran las variables antes de que tomen valor dependiendo el rol del user
    $totalUsers = 0;
    $totalCompanies = 0;
    $totalProjects = 0;
    $totalClients = 0;
    $totalTeams = 0;
    $totalActivities = 0;
    $companyId = 0;
    $myProjects = 0;
    $activitiesToReview = 0;
    $dueActivities = 0;
    $activitiesAvailable = 0;
    $myActivities = 0;
    $completedActivities = 0;
    $myTeams = 0;

    $userByRole = collect();
    $activitiesByStatus = collect();
    $projectsByStatus = collect();
    $activityStats = collect();
    $recentActivity = collect();

    // ! El admin tiene el conteo total de todos los módulos
    if ($user->hasRole('admin')) {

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
            $userByRole = $request->user()->hasRole('admin')
                ? Role::withCount('users')->pluck('users_count', 'name')
                : null;

            // ? Actividades por estatus
            $activitiesByStatus = Activity::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');


            // ? Proyectos por estatus
            $projectsByStatus = Project::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            //* Info de actividad reciente en el sistema
            $recentActivity = ActivityLog::with('causer')
                ->latest()
                ->take(10)
                ->get()
                ->map(fn($log) => [
                    'text' => ($log->causer?->name  ?? 'Sistema') . ', ' . match ($log->description) {
                        'created' => 'creó',
                        'updated' => 'editó',
                        'deleted' => 'eliminó',
                        default => $log->description,
                    } . ' ' . match (class_basename($log->subject_type)) {
                        'Project' => 'el proyecto',
                        'Activity' => 'la actividad',
                        'Company' => 'la empresa',
                        'Client' => 'el cliente',
                        'Team' => 'el equipo',
                        default => 'un registro',
                    } . ' ' . ($log->subject?->name ?? ''),

                    'icon' => match ($log->description) {
                        'created' => 'PhPlus',
                        'updated' => 'PhPencilSimple',
                        'deleted' => 'PhTrash',
                        default => 'PhFileText',
                    },

                    'color' => match ($log->description) {
                        'created' => 'text-success badge-soft badge-success',
                        'updated' => 'text-info badge-soft badge-info',
                        'deleted' => 'text-error badge-soft badge-error',
                        default => 'text-zinc-500 badge-ghost',
                    },

                    'at' => $log->created_at,
                ]);

        }

        // ! El manager solo puede acceder a los conteos de su empresa
        if ($user->hasRole('manager')) {
            $companyId = $user->companies()->pluck('companies.id'); // id de empresa

            // ? Conteo de usuarios
            $totalUsers = User::whereHas('companies', function ($query) use ($companyId) {
                $query->whereIn('companies.id', $companyId);
            })->count();

            // ? Conteo de proyectos
            $totalProjects = Project::whereHas('company', function ($query) use ($companyId) {
                $query->whereIn('companies.id', $companyId);
            })->count();

            // ? Conteo de clientes
            $totalClients = Client::whereHas('company', function ($query) use ($companyId) {
                $query->whereIn('companies.id', $companyId);
            })->count();

            // ? Conteo de equipos
            $totalTeams = Project::where('company_id', $companyId)
                ->has('users')
                ->count();

            // ? Conteo de actividades
            $totalActivities = Activity::whereHas('project', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })->count();

            // ? Proyectos por estatus
            $projectsByStatus = Project::query()
                ->where('company_id', $companyId)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            // ? Actividades por estatus
            $activitiesByStatus = Activity::whereHas('project', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            // ? Actividades a tiempo vs atrasadas
            $activityStats = [
                'on_time' => Activity::whereDate('due_date', '>=', now())
                    ->where('status', '!=', 'Completado')
                    ->count(),

                'late' => Activity::whereDate('due_date', '<', now())
                    ->where('status', '!=', 'Completado')
                    ->count(),
            ];

            // * Info de la actividad reciente en la empresa del user
            $recentActivity = ActivityLog::with(['causer', 'subject'])
                ->whereHasMorph('causer', [User::class], function ($q) use ($companyId) {
                    $q->whereHas('companies', fn($c) => $c->whereIn('companies.id', $companyId));
                })
                ->latest()
                ->take(10)
                ->get()
                ->map(fn($log) => [
                    'text' => ($log->causer?->name  ?? 'Sistema') . ', ' . match ($log->description) {
                        'created' => 'creó',
                        'updated' => 'editó',
                        'deleted' => 'eliminó',
                        default => $log->description,
                    } . ' ' . match (class_basename($log->subject_type)) {
                        'Project' => 'el proyecto',
                        'Activity' => 'la actividad',
                        'Company' => 'la empresa',
                        'Client' => 'el cliente',
                        'Team' => 'el equipo',
                        default => 'un registro',
                    } . ' ' . ($log->subject?->name ?? ''),

                    'icon' => match ($log->description) {
                        'created' => 'PhPlus',
                        'updated' => 'PhPencilSimple',
                        'deleted' => 'PhTrash',
                        default => 'PhFileText',
                    },

                    'color' => match ($log->description) {
                        'created' => 'text-success badge-soft badge-success',
                        'updated' => 'text-info badge-soft badge-info',
                        'deleted' => 'text-error badge-soft badge-error',
                        default => 'text-zinc-500 badge-ghost',
                    },

                    'at' => $log->created_at,
                ]);
        }

        // ! El team leader solo puede acceder a los proyectos que le fueron asignados
        if ($user->hasRole('team-leader')) {

            // ? Se obtiene los proyectos en los que el usuario es líder
            $projectIds = $user->project_team()
                ->wherePivot('role', 'Lider')
                ->pluck('projects.id');

            // ? Conteo de proyectos
            $myProjects = Project::whereIn('id', $projectIds)
            ->with(['area:id,name'])
            ->withCount([
                'activity',
                'activity as completed_count' => fn($q) => $q->where('status', 'Completado'),
            ])
            ->get()
            ->map(fn($p) => [
                    'id'        => $p->id,
                    'name'      => $p->name,
                    'status'    => $p->status,
                    'area'      => $p->area?->name,
                    'progress'  => $p->activity_count
                        ? round($p->completed_count / $p->activity_count * 100)
                        : 0,
                ]);

            // ? Conteo de actividades a revisar
            $activitiesToReview = Activity::whereIn('project_id', $projectIds)
            ->where('status', 'Revision')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'name' => $a->name,
                'priority' => $a->priority,
                'status' => $a->status,
                'project_id' => $a->project_id
            ]);

            // ? Conteo de actividades disponibles (sin responsable)
            $activitiesAvailable = Activity::whereIn('project_id', $projectIds)
            ->whereDoesntHave('users')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'name' => $a->name,
                'priority' => $a->priority,
                'status' => $a->status,
                'project_id' => $a->project_id
            ]);

            // ? Conteo de actividades vencidas o próximas a vencer
            $tomorrow = today()->addDay();
            $dueActivities = Activity::whereIn('project_id', $projectIds)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<=', $tomorrow)
                ->where('status', '!=', 'Completado')
                ->with(['project:id,name'])
                ->get()
                ->map(function ($a) {
                    $due = Carbon::parse($a->due_date)->startOfDay();

                    return [
                        'id'           => $a->id,
                        'name'         => $a->name,
                        'status'       => $a->status,
                        'project_id'   => $a->project_id,
                        'project_name' => $a->project?->name,
                        'due_date'     => $a->due_date,
                        'when'         => $due->lt(today()) ? 'Vencida' : ($due->eq(today()) ? 'Vence hoy' : 'Vence mañana'),
                    ];
                });

            // ? Actividades por estatus
            $activitiesByStatus = Activity::whereIn('project_id', $projectIds)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            // ? Conteo de equipos
            $myTeams = $user->project_team()
                ->where('projects.status', '!=', 'Completado')
                ->withCount('activity')
                ->get()
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'status' => $p->status,
                    'role'   => $p->pivot->role,
                ]);

            // * Info de la actividad reciente en la empresa del user
            $recentActivity = ActivityLog::with(['causer', 'subject'])
                ->whereHasMorph('causer', [User::class], function ($q) use ($projectIds) {
                    $q->whereHas('project_team', fn($p) => $p->whereIn('projects.id', $projectIds));
                })
                ->latest()
                ->take(10)
                ->get()
                ->map(fn($log) => [
                    'text' => ($log->causer?->name  ?? 'Sistema') . ', ' . match ($log->description) {
                        'created' => 'creó',
                        'updated' => 'editó',
                        'deleted' => 'eliminó',
                        default => $log->description,
                    } . ' ' . match (class_basename($log->subject_type)) {
                        'Project' => 'el proyecto',
                        'Activity' => 'la actividad',
                        'Client' => 'el cliente',
                        'Team' => 'el equipo',
                        default => 'un registro',
                    } . ' ' . ($log->subject?->name ?? ''),

                    'icon' => match ($log->description) {
                        'created' => 'PhPlus',
                        'updated' => 'PhPencilSimple',
                        'deleted' => 'PhTrash',
                        default => 'PhFileText',
                    },

                    'color' => match ($log->description) {
                        'created' => 'text-success badge-soft badge-success',
                        'updated' => 'text-info badge-soft badge-info',
                        'deleted' => 'text-error badge-soft badge-error',
                        default => 'text-zinc-500 badge-ghost',
                    },

                    'at' => $log->created_at,
                ]);

        }

        // ! El user solo puede acceder a los proyectos que le fueron asignados
        if ($user->hasRole('user')) {

            // ? Se obtiene los proyectos en los que el usuario es líder
            $projectIds = $user->project_team()
                ->wherePivot('role', 'Miembro')
                ->pluck('projects.id');

            // ? Conteo de proyectos
            $myProjects = Project::whereIn('id', $projectIds)
            ->with(['area:id,name'])
            ->withCount([
                'activity',
                'activity as completed_count' => fn($q) => $q->where('status', 'Completado'),
            ])
            ->get()
            ->map(fn ($p) => [
                    'id'        => $p->id,
                    'name'      => $p->name,
                    'status'    => $p->status,
                    'area'      => $p->area?->name,
                    'progress'  => $p->activity_count
                        ? round($p->completed_count / $p->activity_count * 100)
                        : 0,
                ]);

            // ? Conteo de actividades
            $myActivities = Activity::whereIn('project_id', $projectIds)
            ->where('status', '!=', 'Completado')
            ->with(['project:id,name'])
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'name' => $a->name,
                'priority' => $a->priority,
                'status' => $a->status,
                'project_id' => $a->project_id,
                'project_name' => $a->project?->name
            ]);

            // ? Conteo de actividades próximas a vencer
            $tomorrow = today()->addDay();
            $dueActivities = Activity::whereIn('project_id', $projectIds)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<=', $tomorrow)
                ->where('status', '!=', 'Completado')
                ->with(['project:id,name'])
                ->get()
                ->map(function ($a) {
                    $due = Carbon::parse($a->due_date)->startOfDay();

                    return [
                        'id'           => $a->id,
                        'name'         => $a->name,
                        'status'       => $a->status,
                        'project_id'   => $a->project_id,
                        'project_name' => $a->project?->name,
                        'due_date'     => $a->due_date,
                        'when'         => $due->lt(today()) ? 'Vencida' : ($due->eq(today()) ? 'Vence hoy' : 'Vence mañana'),
                    ];
                });

            // ? Conteo de actividades completadas
            $completedActivities = Activity::whereIn('project_id', $projectIds)
                ->where('status', '===', 'Completado')
                ->count();

            // ? Conteo de equipos
            $myTeams = $user->project_team()
                ->where('projects.status', '!=', 'Completado')
                ->withCount('activity')
                ->get()
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'status' => $p->status,
                    'role'   => $p->pivot->role,
                ]);

        }

        return inertia('Home/HomePage', [
            'companyId' => $companyId,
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
            ],
            'roleStats' => [
                'admin' => $userByRole['admin'] ?? 0,
                'manager' => $userByRole['manager'] ?? 0,
                'team-leader' => $userByRole['team-leader'] ?? 0,
                'user' => $userByRole['user'] ?? 0,
            ],
            'projectStats' => [
                'pendiente' => $projectsByStatus['Pendiente'] ?? 0,
                'progreso' => $projectsByStatus['En progreso'] ?? 0,
                'completado' => $projectsByStatus['Completado'] ?? 0
            ],
            'activityStats' => $activityStats,
            'myProjects' => $myProjects,
            'activitiesToReview' => $activitiesToReview,
            'activitiesAvailable' => $activitiesAvailable,
            'dueActivities' => $dueActivities,
            'myActivities' => $myActivities,
            'completedActivities' => $completedActivities,
            'myTeams' => $myTeams,
            'recentActivity' => $recentActivity
        ]);
    }
}
