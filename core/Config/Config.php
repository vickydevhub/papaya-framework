<?php

namespace Core\Config;

class Config
{
    protected static array $items = [];

    public static function load(): void
    {
        $path = dirname(__DIR__, 2) . '/config';

        $files = glob($path . '/*.php');

        foreach ($files as $file) {

            $key = basename($file, '.php');

            static::$items[$key] = require $file;
        }
    }

    public static function get(
        string $key,
        mixed $default = null
    ): mixed {

        $segments = explode('.', $key);

        $config = static::$items;

        foreach ($segments as $segment) {

            if (! isset($config[$segment])) {
                return $default;
            }

            $config = $config[$segment];
        }

        return $config;
    }
}