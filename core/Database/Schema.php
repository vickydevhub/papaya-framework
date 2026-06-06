<?php

namespace Core\Database;

class Schema
{
    public static function create(
        string $table,
        callable $callback
    ): void {

        $blueprint = new Blueprint();

        $callback($blueprint);

        $sql = sprintf(
            "CREATE TABLE %s (%s)",
            $table,
            $blueprint->build()
        );

        Database::connection()
            ->exec($sql);
    }
}