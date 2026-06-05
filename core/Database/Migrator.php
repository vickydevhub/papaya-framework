<?php

namespace Core\Database;

class Migrator
{
    public function migrate(): void
    {
        $pdo = Database::connection();

        $sql = "
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ";

        $pdo->exec($sql);

        echo "Migration table ready.\n";
    }
}