<?php

namespace App\Providers;

use App\Support\ProjectDatabase;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        // Laravel normally skips console command events in the testing environment.
        if ($this->app->runningUnitTests()) {
            $this->app->make(Kernel::class)->rerouteSymfonyCommandEvents();
        }

        Event::listen(CommandStarting::class, function (CommandStarting $event): void {
            if ($event->command !== 'migrate' && ! str_starts_with($event->command, 'migrate:') && $event->command !== 'db:wipe') {
                return;
            }

            $environment = $event->input->getParameterOption('--env') ?: $this->app->environment();
            if (in_array($environment, ['local', 'testing'], true) || $this->app->environment('local', 'testing')) {
                ProjectDatabase::verify($this->app, $environment, $event->input->getParameterOption('--database', null));
            }
        });
    }
}
