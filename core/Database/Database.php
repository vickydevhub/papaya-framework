<?php

namespace Core\Database;

use PDO;
use PDOException;

class Database
{
    protected static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (static::$connection !== null) {
            return static::$connection;
        }

        $driver = config('database.driver');
        $host = config('database.host');
        $port = config('database.port');
        $database = config('database.database');
        $username = config('database.username');
        $password = config('database.password');
        $charset = config('database.charset');

        $dsn = sprintf(
            '%s:host=%s;port=%s;dbname=%s;charset=%s',
            $driver,
            $host,
            $port,
            $database,
            $charset
        );

        try {

            static::$connection = new PDO(
                $dsn,
                $username,
                $password
            );

            static::$connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            static::$connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            return static::$connection;

        } catch (PDOException $exception) {

            die(
                'Database Connection Failed: '
                . $exception->getMessage()
            );
        }
    }
}