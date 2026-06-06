<?php

namespace Core\Database;

class Blueprint
{
    protected array $columns = [];

    public function id(): void
    {
        $this->columns[] =
            "id INT AUTO_INCREMENT PRIMARY KEY";
    }

    public function string(
        string $name,
        int $length = 255
    ): void {

        $this->columns[] =
            "{$name} VARCHAR({$length})";
    }

    public function integer(
        string $name
    ): void {

        $this->columns[] =
            "{$name} INT";
    }

    public function timestamps(): void
    {
        $this->columns[] =
            "created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";

        $this->columns[] =
            "updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";
    }

    public function build(): string
    {
        return implode(
            ",\n",
            $this->columns
        );
    }
}