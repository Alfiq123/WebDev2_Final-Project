<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\SiteProfile;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $email = Str::transliterate(Str::lower((string) $request->string('email')));

            return Limit::perMinute(5)
                ->by($email.'|'.$request->ip())
                ->response(function () {
                    return back()
                        ->withErrors(['email' => 'Terlalu sering gagal masuk. Coba lagi 1 menit lagi, ya.'])
                        ->onlyInput('email');
                });
        });

        View::composer(['layouts.public', 'layouts.user', 'layouts.admin'], function ($view): void {
            $view->with('site', once(fn (): ?SiteProfile => SiteProfile::query()->first()));
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('unreadContactsCount', once(
                fn (): int => Contact::query()->where('is_read', false)->count()
            ));
        });
    }
}
