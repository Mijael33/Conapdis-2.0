<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Sentry\State\Scope;

class SentryContext
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->bound('sentry')) {
            try {
                \Sentry\configureScope(function (Scope $scope) use ($request) {
                    if ($user = $request->user()) {
                        $scope->setUser([
                            'id' => $user->id,
                            'email' => $user->email ?? null,
                            'username' => $user->name ?? ($user->email ?? 'user'),
                        ]);
                        if (property_exists($user, 'role_id')) {
                            $scope->setTag('role_id', (string)$user->role_id);
                        }
                    } else {
                        $scope->setUser(null);
                    }
                    $scope->setTag('app.env', config('app.env'));
                    $scope->setTag('app.locale', app()->getLocale());
                });
            } catch (\Throwable $e) {
                // swallow
            }
        }
        return $next($request);
    }
}
