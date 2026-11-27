<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Prevent tests from running against a non-SQLite database (e.g. cached production config).
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app->make('config')->get('database.default');

        if ($connection !== 'sqlite') {
            throw new \RuntimeException(
                "Abortado: los tests están intentando usar la conexión \"{$connection}\" en lugar de \"sqlite\". Ejecuta \"php artisan optimize:clear\" primero."
            );
        }

        return $app;
    }
}
