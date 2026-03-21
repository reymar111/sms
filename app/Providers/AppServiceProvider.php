<?php

namespace App\Providers;

use App\Models\Athlete;
use App\Models\GameMatch;
use App\Models\MatchResult;
use App\Policies\AthletePolicy;
use App\Policies\MatchResultPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        Vite::prefetch(concurrency: 3);

        Gate::policy(Athlete::class, AthletePolicy::class);
        Gate::policy(MatchResult::class, MatchResultPolicy::class);

        Route::model('match', GameMatch::class);
    }
}
