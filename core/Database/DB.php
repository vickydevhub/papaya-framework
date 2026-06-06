<?php

namespace Core\Database;

class DB
{
    public static function table(
        string $table
    ): QueryBuilder {

        return (new QueryBuilder())
            ->table($table);
    }
}