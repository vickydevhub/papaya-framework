<?php

namespace Core\Environment;

class Environment
{
    protected static array $variables = [];

    public static function load(): void
    {
        $path = dirname(__DIR__, 2) . '/.env';

        if (! file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);

            static::$variables[trim($key)] = trim($value);
        }
    }

    public static function get(
        string $key,
        mixed $default = null
    ): mixed {

        return static::$variables[$key] ?? $default;
    }
}