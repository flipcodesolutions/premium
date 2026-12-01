<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        if (app()->environment('production') || request()->header('x-forwarded-proto') === 'https' || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Ensure all outgoing emails carry the Australian (Melbourne) Date header
        Event::listen(MessageSending::class, function (MessageSending $event) {
            try {
                $tz = config('app.display_timezone', 'Australia/Melbourne');
                $auDate = new \DateTimeImmutable('now', new \DateTimeZone($tz));
                if (isset($event->message) && method_exists($event->message, 'date')) {
                    $event->message->date($auDate);
                }
            } catch (\Throwable $e) {
                // Keep default date if timezone construction fails
            }
        });

        view()->composer(['components.navbar', 'components.footer'], function ($view) {
            try {
                $navServices = \App\Models\Service::where('status', true)->ordered()->get();
                $view->with('navServices', $navServices);
            } catch (\Throwable $e) {
                $view->with('navServices', collect());
            }

            try {
                $footerCrmMasters = \App\Models\CrmMaster::where('status', true)
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->orderBy('id', 'asc')
                    ->get();
                $view->with('footerCrmMasters', $footerCrmMasters);
            } catch (\Throwable $e) {
                $view->with('footerCrmMasters', collect());
            }
        });
    }
}
