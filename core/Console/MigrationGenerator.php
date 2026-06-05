<?php

namespace Core\Console;

class MigrationGenerator
{
    public function create(string $name): void
    {
        $timestamp = date('YmdHis');

        $filename = $timestamp . '_' . $name . '.php';

        $path = dirname(__DIR__, 2)
            . '/database/migrations/'
            . $filename;

        $class = str_replace(
            ' ',
            '',
            ucwords(
                str_replace(
                    '_',
                    ' ',
                    $name
                )
            )
        );

        $content = <<<PHP
<?php

class {$class}
{
    public function up(): void
    {

    }

    public function down(): void
    {

    }
}

PHP;

        file_put_contents(
            $path,
            $content
        );

        echo "Created: {$filename}\n";
    }
}