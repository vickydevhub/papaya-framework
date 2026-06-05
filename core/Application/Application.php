<?php
namespace Core\Application;

use Core\Http\Request;
use Core\Http\Response;
use Core\Routing\Router;

class Application
{
    public function run(): void
    {
        $request = new Request();

        $router = new Router();

        $result = $router->dispatch($request);

        if ($result === null) {
            $response = new Response(
                '404 Not Found',
                404
            );
        } else {
            $response = new Response(
                (string) $result
            );
        }

        $response->send();
    }
}