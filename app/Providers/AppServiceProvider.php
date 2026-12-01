<?php

namespace App\Providers;

use App\Contracts\FoodAnalysisProviderInterface;
use App\Models\User;
use App\Services\Audit\AuditLogService;
use App\Services\Nutrition\GroqFoodAnalysisProvider;
use App\Services\Nutrition\LocalDemoFoodAnalysisProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(FoodAnalysisProviderInterface::class, function ($app) {
            return match (config('nutrition.food_analysis_provider')) {
                'groq' => filled(config('services.groq.api_key'))
                    ? $app->make(GroqFoodAnalysisProvider::class)
                    : $app->make(LocalDemoFoodAnalysisProvider::class),
                'local_demo', null => $app->make(LocalDemoFoodAnalysisProvider::class),
                default => $app->make(LocalDemoFoodAnalysisProvider::class),
            };
        });

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('food-analysis', fn (Request $request): Limit => Limit::perMinute(5)
            ->by('food-analysis:'.($request->user()?->getAuthIdentifier() ?? $request->ip())));

        Event::listen(Login::class, function (Login $event): void {
            app(AuditLogService::class)->record($event->user, 'auth.login', $event->user);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user instanceof User) {
                app(AuditLogService::class)->record($event->user, 'auth.logout', $event->user);
            }
        });

        Event::listen(Registered::class, function (Registered $event): void {
            if ($event->user instanceof User) {
                app(AuditLogService::class)->record($event->user, 'auth.registered', $event->user);
            }
        });
    }
}
