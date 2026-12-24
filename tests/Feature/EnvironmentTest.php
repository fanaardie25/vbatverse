<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use LogicException;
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
}
