<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use LogicException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function test_it_uses_the_dedicated_mysql_database(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('mysql', DB::getDefaultConnection());
        $this->assertSame('vbatverse_testing', DB::scalar('SELECT DATABASE()'));
        $this->assertSame('vbatverse_test', DB::scalar("SELECT SUBSTRING_INDEX(CURRENT_USER(), '@', 1)"));
    }

    public function test_it_rejects_the_development_database_before_schema_changes(): void
    {
        config(['database.connections.mysql.database' => 'vbatverse_local']);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Database pengujian tidak aman');
        $this->ensureTestingDatabase($this->app);
    }

    public function test_it_rejects_a_different_mysql_port(): void
    {
        config(['database.connections.mysql.port' => '3306']);

        $this->expectException(LogicException::class);
        $this->ensureTestingDatabase($this->app);
    }

    public function test_it_rejects_a_different_mysql_host(): void
    {
        config(['database.connections.mysql.host' => 'localhost']);

        $this->expectException(LogicException::class);
        $this->ensureTestingDatabase($this->app);
    }

    public function test_artisan_rejects_a_database_url_before_running_migrations(): void
    {
        $command = new Process(
            [PHP_BINARY, 'artisan', 'migrate:status', '--env=testing', '--no-ansi'],
            base_path(),
            ['DB_URL' => 'mysql://127.0.0.1:3307/vbatverse_testing']
        );
        $command->run();

        $this->assertFalse($command->isSuccessful());
        $this->assertStringContainsString('Database pengujian tidak aman', $command->getOutput().$command->getErrorOutput());
    }
}
