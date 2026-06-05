<?php

namespace Core\View;

class View
{
    public static function render(
        string $view
    ): string {

        $path = dirname(__DIR__, 2)
            . '/app/Views/'
            . $view
            . '.php';

        ob_start();

        require $path;

        return ob_get_clean();
    }
}