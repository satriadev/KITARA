<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use App\Services\Matching\MatchingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MatchingService::class, fn (): MatchingService => new MatchingService(
            requiredWeight: (int) config('matching.required_weight', 3),
            optionalWeight: (int) config('matching.optional_weight', 1),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('vendor.pagination.default');
        Carbon::setLocale((string) config('app.locale', 'id'));

        Gate::define('access-admin', static fn (User $user): bool => $user->role === Role::Admin);

        /** @var array<class-string, class-string> $policies */
        $policies = config('authz.policies', []);

        foreach ($policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
