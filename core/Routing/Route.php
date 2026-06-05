<?php
namespace Core\Routing;

class Route
{
    protected static array $routes = [];

    public static function get(string $uri, callable|array|string $action): void
    {
        static::$routes['GET'][$uri] = $action;
    }

    public static function post(string $uri, callable|array|string $action): void
    {
        static::$routes['POST'][$uri] = $action;
    }

    public static function all(): array
    {
        return static::$routes;
    }
}