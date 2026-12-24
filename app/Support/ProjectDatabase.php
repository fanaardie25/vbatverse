<?php

namespace App\Support;

use Illuminate\Foundation\Application;
use LogicException;

final class ProjectDatabase
{
    public static function verify(Application $app, string $environment, ?string $connection = null): void
    {
        [$database, $account, $message] = match ($environment) {
            'testing' => ['vbatverse_testing', 'vbatverse_test', 'Database pengujian tidak aman'],
            'local' => ['vbatverse_local', 'vbatverse_app', 'Database lokal tidak aman'],
            default => throw new LogicException('Lingkungan database tidak dikenali.'),
        };

        $config = $app['config']->get('database.connections.mysql');
        if (! $app->environment($environment)
            || $app['config']->get('database.default') !== 'mysql'
            || ($connection !== null && $connection !== 'mysql')
            || ! empty($config['url'])
            || ! empty($config['unix_socket'])
            || $config['host'] !== '127.0.0.1'
            || (string) $config['port'] !== '3307'
            || $config['database'] !== $database
            || $config['username'] !== $account
        ) {
            throw new LogicException($message.'. Periksa konfigurasi koneksi.');
        }

        $target = $app['db']->connection('mysql')->selectOne(
            'SELECT DATABASE() AS db_name, CURRENT_USER() AS db_user, @@port AS port, @@datadir AS data_dir',
            [], false
        );
        $directory = realpath($app->basePath('.tools/mysql'));

        if ($target->db_name !== $database
            || $target->db_user !== $account.'@127.0.0.1'
            || (int) $target->port !== 3307
            || $directory === false
            || realpath($target->data_dir) !== $directory
        ) {
            throw new LogicException($message.'. Koneksi aktual tidak sesuai.');
        }
    }
}
