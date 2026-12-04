<?php

namespace App\Providers;

use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Recommendation;
use App\Models\Skill;
use App\Policies\AdminManagedPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('contact-form', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('admin-login', function (Request $request) {
            return Limit::perMinute(6)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });

        foreach ([
            Profile::class,
            Project::class,
            Skill::class,
            Experience::class,
            Education::class,
            Certification::class,
            ContactMessage::class,
            Recommendation::class,
        ] as $model) {
            Gate::policy($model, AdminManagedPolicy::class);
        }
    }
}
