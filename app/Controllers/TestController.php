<?php

namespace App\Controllers;

use Core\Database\Database;

class TestController
{
    public function database(): string
    {
        Database::connection();

        return 'Database Connected Successfully';
    }
}