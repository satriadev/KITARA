<?php

declare(strict_types=1);

use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

it('protects every named route outside the single public allowlist and enforces admin gate', function () {
    /** @var list<string> $publicRoutes */
    $publicRoutes = config('authz.public_routes', []);
    /** @var list<string> $authOnlyRoutes */
    $authOnlyRoutes = config('authz.auth_only_routes', []);

    $registeredNames = [];

    /** @var RoutingRoute $route */
    foreach (Route::getRoutes() as $route) {
        $name = $route->getName();
        $middleware = $route->gatherMiddleware();

        // Skip framework/vendor routes registered outside the web stack.
        if (! in_array('web', $middleware, true)) {
            continue;
        }

        expect($middleware)->not->toContain('role');
        foreach ($middleware as $entry) {
            expect(is_string($entry) && str_starts_with($entry, 'role:'))
                ->toBeFalse("Route [{$route->uri()}] still uses role middleware [{$entry}].");
        }

        if ($name === null || $name === '') {
            continue;
        }

        $registeredNames[] = $name;

        if (str_starts_with($route->uri(), 'admin') || str_starts_with($name, 'admin.')) {
            expect($middleware)->toContain('can:access-admin');
        }

        if (in_array($name, $publicRoutes, true)) {
            continue;
        }

        expect($middleware)->toContain('auth');

        if (! in_array($name, $authOnlyRoutes, true)) {
            expect($middleware)->toContain('otp.verified');
        }
    }

    foreach (array_merge($publicRoutes, $authOnlyRoutes) as $configuredName) {
        expect($registeredNames)->toContain($configuredName);
    }
});
