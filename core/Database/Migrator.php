<?php

namespace Core\Database;

class Migrator
{
    public function migrate(): void
    {
        $db = Database::connection();

        $db->exec("
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) UNIQUE,
                executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $executed = $db
            ->query(
                "SELECT migration FROM migrations"
            )
            ->fetchAll(
                \PDO::FETCH_COLUMN
            );

        $files = glob(
            dirname(__DIR__, 2)
            . '/database/migrations/*.php'
        );

        foreach ($files as $file) {

            $filename = basename($file);

            if (in_array(
                $filename,
                $executed
            )) {
                continue;
            }

            require_once $file;

            $class = pathinfo(
                $filename,
                PATHINFO_FILENAME
            );

            $class = preg_replace(
                '/^\d+_/',
                '',
                $class
            );

            $class = str_replace(
                ' ',
                '',
                ucwords(
                    str_replace(
                        '_',
                        ' ',
                        $class
                    )
                )
            );

            $migration = new $class();

            $migration->up($db);

            $statement = $db->prepare(
                "INSERT INTO migrations (migration)
                 VALUES (?)"
            );

            $statement->execute([
                $filename
            ]);

            echo "Migrated: {$filename}\n";
        }

        echo "Done.\n";
    }
}