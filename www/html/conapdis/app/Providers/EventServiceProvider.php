<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * The subscriber classes to register.
     *
     * @var array<int, class-string>
     */
    protected $subscribe = [];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        if (class_exists(\App\Listeners\EmailLoggingSubscriber::class)) {
            Event::subscribe(\App\Listeners\EmailLoggingSubscriber::class);
        }

        // Global Eloquent audit listeners
        $logger = app(\App\Services\AuditLogger::class);

        Event::listen('eloquent.created: *', function ($eventName, array $data) use ($logger) {
            $model = $data[0] ?? null;
            if ($model) { $logger->logModelEvent($model, 'created'); }
        });

        Event::listen('eloquent.updated: *', function ($eventName, array $data) use ($logger) {
            $model = $data[0] ?? null;
            if ($model) { $logger->logModelEvent($model, 'updated'); }
        });

        Event::listen('eloquent.deleted: *', function ($eventName, array $data) use ($logger) {
            $model = $data[0] ?? null;
            if ($model) { $logger->logModelEvent($model, 'deleted'); }
        });

        Event::listen('eloquent.restored: *', function ($eventName, array $data) use ($logger) {
            $model = $data[0] ?? null;
            if ($model) { $logger->logModelEvent($model, 'restored'); }
        });
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
