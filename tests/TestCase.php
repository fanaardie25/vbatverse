<?php

namespace Tests;

use App\Support\ProjectDatabase;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        // Check before Laravel runs database migration traits.
        $this->ensureTestingDatabase($app);

        return $app;
    }

    protected function ensureTestingDatabase(Application $app): void
    {
        ProjectDatabase::verify($app, 'testing');
    }
}
