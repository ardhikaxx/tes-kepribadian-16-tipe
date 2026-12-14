<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! is_file(public_path('css/style.css'))) {
            $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
            if (is_string($docRoot) && $docRoot !== '') {
                $trimmed = rtrim($docRoot, '/\\');
                if (is_file($trimmed.DIRECTORY_SEPARATOR.'css'.DIRECTORY_SEPARATOR.'style.css')) {
                    $this->app->usePublicPath($trimmed);
                }
            }
        }
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        RateLimiter::for('login', function (Request $request): Limit {
            $identifier = Str::lower(trim((string) $request->input('identifier', '')));

            return Limit::perMinute(10)->by($identifier.'|'.$request->ip());
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(6)->by($request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request): Limit {
            $email = Str::lower(trim((string) $request->input('email', '')));

            return Limit::perMinute(10)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('quiz-answer', function (Request $request): Limit {
            return Limit::perMinute(120)->by(($request->user()?->id ?? 'guest').'|'.$request->ip());
        });

        RateLimiter::for('contact', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('payment-checkout', function (Request $request): Limit {
            return Limit::perMinute(10)->by(($request->user()?->id ?? 'guest').'|'.$request->ip());
        });

        View::composer('*', function ($view): void {
            $view->with('siteSettings', SiteSetting::allCached());
        });
    }
}
