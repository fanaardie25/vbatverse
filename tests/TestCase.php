<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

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
        $config = $app['config'];
        if (! $app->environment('testing')
            || $config->get('database.default') !== 'mysql'
            || $config->get('database.connections.mysql.database') !== 'vbatverse_testing'
            || $config->get('database.connections.mysql.username') !== 'vbatverse_test'
            || $config->get('database.connections.mysql.url')
        ) {
            throw new LogicException('Database pengujian tidak aman. Periksa .env.testing.');
        }

        $target = $app['db']->connection()->selectOne(
            "SELECT DATABASE() AS db_name, SUBSTRING_INDEX(CURRENT_USER(), '@', 1) AS db_user"
        );

        if ($target->db_name !== 'vbatverse_testing' || $target->db_user !== 'vbatverse_test') {
            throw new LogicException('Database pengujian tidak aman. Koneksi aktual tidak sesuai.');
        }
    }
}
