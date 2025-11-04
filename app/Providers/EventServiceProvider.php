<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\ContactScoreProcessed;
use App\Listeners\LogContactScore;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ContactScoreProcessed::class => [
            LogContactScore::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
