<?php

namespace Core\Database;

class QueryBuilder
{
    protected string $table;

    protected array $where = [];

    public function table(
        string $table
    ): self {

        $this->table = $table;

        return $this;
    }

    public function where(
        string $column,
        mixed $value
    ): self {

        $this->where = [
            $column,
            $value
        ];

        return $this;
    }

    public function get(): array
    {
        $pdo = Database::connection();

        $sql = "SELECT * FROM {$this->table}";

        if (! empty($this->where)) {

            $sql .= " WHERE {$this->where[0]} = ?";
        }

        $statement = $pdo->prepare($sql);

        if (! empty($this->where)) {
            $statement->execute([
                $this->where[1]
            ]);
        } else {
            $statement->execute();
        }

        return $statement->fetchAll();
    }

    public function first(): array|null
    {
        $result = $this->get();

        return $result[0] ?? null;
    }

    public function insert(
        array $data
    ): bool {
    
        $columns = implode(
            ', ',
            array_keys($data)
        );
    
        $placeholders = implode(
            ', ',
            array_fill(
                0,
                count($data),
                '?'
            )
        );
    
        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            $columns,
            $placeholders
        );
    
        $statement = Database::connection()
            ->prepare($sql);
    
        return $statement->execute(
            array_values($data)
        );
    }

    public function update(
        array $data
    ): bool {
    
        if (empty($this->where)) {
            return false;
        }
    
        $fields = [];
    
        foreach ($data as $column => $value) {
            $fields[] = "{$column} = ?";
        }
    
        $sql = sprintf(
            "UPDATE %s SET %s WHERE %s = ?",
            $this->table,
            implode(', ', $fields),
            $this->where[0]
        );
    
        $values = array_values($data);
    
        $values[] = $this->where[1];
    
        $statement = Database::connection()
            ->prepare($sql);
    
        return $statement->execute(
            $values
        );
    }

    public function delete(): bool
    {
        if (empty($this->where)) {
            return false;
        }

        $sql = sprintf(
            "DELETE FROM %s WHERE %s = ?",
            $this->table,
            $this->where[0]
        );

        $statement = Database::connection()
            ->prepare($sql);

        return $statement->execute([
            $this->where[1]
        ]);
    }
}