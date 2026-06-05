<?php

namespace Core\Console;
use Core\Database\Migrator;
use Core\Console\MigrationGenerator;
use Core\Console\ControllerGenerator;

class Console
{
    public function run(array $argv): void
    {
        $command = $argv[1] ?? '';

        switch ($command) {

            case '':
                $this->welcome();
                break;

            case 'migrate':
                (new Migrator())->migrate();
                break;

            case 'make:migration':

                $name = $argv[2] ?? null;
        
                if (! $name) {
                    echo "Migration name required.\n";
                    break;
                }
        
                (new MigrationGenerator())
                    ->create($name);
        
                break;

            case 'make:controller':

                $name = $argv[2] ?? null;
            
                if (! $name) {
                    echo "Controller name required.\n";
                    break;
                }
            
                (new ControllerGenerator())
                    ->create($name);
            
                break;

            default:
                echo "Unknown command: {$command}\n";
        }
    }

    protected function welcome(): void
    {
        echo "\n";
        echo "=====================================\n";
        echo "        Papaya Framework\n";
        echo "=====================================\n";
        echo "\n";
        echo "Available Commands:\n";
        echo "\n";
        echo "  php papaya\n";
        echo "\n";
    }
}