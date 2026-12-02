<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits()
    {
        $connection = DB::connection();
        if ($connection->getDatabaseName() !== 'gastrocontrol_test'
            || $connection->selectOne('SELECT DATABASE() AS nombre', [], false)->nombre !== 'gastrocontrol_test') {
            throw new RuntimeException('Pruebas abortadas: se requiere gastrocontrol_test.');
        }

        return parent::setUpTraits();
    }
}
