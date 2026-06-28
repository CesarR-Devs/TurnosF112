<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Resource;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $colorRegistry = [];
        if ($request->user()) {
            $colorRegistry = Resource::active()
                ->get(['id', 'type', 'name', 'color_hex'])
                ->keyBy('id')
                ->map(fn($r) => [
                    'name'     => $r->name,
                    'colorHex' => $r->color_hex,
                    'type'     => $r->type,
                ])
                ->toArray();
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id'           => $request->user()->id,
                    'name'         => $request->user()->name,
                    'username'     => $request->user()->username,
                    'role'         => $request->user()->role,
                    'email'        => $request->user()->email,
                    'is_protected' => $request->user()->is_protected,
                ] : null,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
            ],
            'colorRegistry' => $colorRegistry,
            'errors' => fn () => $request->session()->get('errors')
                ? $request->session()->get('errors')->getBag('default')->getMessages()
                : (object)[],
        ];
    }
}
