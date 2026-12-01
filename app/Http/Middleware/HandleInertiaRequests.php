<?php

namespace App\Http\Middleware;

use App\Models\Client;
use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
        'flash' => [
            'success' => fn () => $request->session()->get('success'),
            'error' => fn () => $request->session()->get('error'),
        ],
        'auth' => [
            'user' => $request->user() ?[
            'id' => $request->user()->id,
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'roles' => $request->user()->getRoleNames(),
            'permissions' => $request->user()->getAllPermissions()->pluck('name'),
            'notificationCount' => $request->user()->unreadNotifications()->count(),
            'profile_photo_url' => $request->user()->profile_photo_url,
        ] : null,

        'permissions' => $request->user() ? [
            'projects.view'  => $request->user()->can('viewAny', Project::class),
            'projects.create' => $request->user()->can('create', Project::class),
            'companies.view' => $request->user()->can('viewAny', Company::class),
            'users.view' => $request->user()->can('viewAny', User::class),
            'users.create' => $request->user()->can('create', User::class),
            'clients.view' => $request->user()->can('viewAny', Client::class)
        ] : [],
            ],
        ]);
    }
}
