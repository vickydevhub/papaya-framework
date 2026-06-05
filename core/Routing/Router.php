<?php
namespace Core\Routing;

use Core\Http\Request;
use Core\Container\Container;

Class Router
{
   public function dispatch(Request $request): mixed
   {
        $method = $request->method();
        $uri = $request->uri();

        $routes = Route::all();

        if (! isset($routes[$method][$uri])) {
            return null;
        }

        $action = $routes[$method][$uri];

        if (is_callable($action)) {
            return $action();
        }

        if (is_array($action)) {
            $container = new Container();

            $controller = $container->make(
                $action[0]
            );

            $method = $action[1];
    
            return $controller->$method();
        }

        return null;
   }
}
