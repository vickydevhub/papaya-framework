<?php

namespace Core\Console;

class ControllerGenerator
{
    public function create(string $name): void
    {
        if (! str_ends_with($name, 'Controller')) {
            $name .= 'Controller';
        }

        $path = dirname(__DIR__, 2)
            . '/app/Controllers/'
            . $name
            . '.php';

        if (file_exists($path)) {
            echo "Controller already exists.\n";
            return;
        }

        $content = <<<PHP
<?php

namespace App\Controllers;

class {$name}
{
    public function index(): string
    {
        return '{$name} works!';
    }
}

PHP;

        file_put_contents(
            $path,
            $content
        );

        echo "Created: {$name}.php\n";
    }
}