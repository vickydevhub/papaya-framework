<?php
use Core\Database\Schema;
class CreateUsersTable
{
    public function up(): void
    {
        Schema::create(
            'users',
            function ($table) {

                $table->id();

                $table->string(
                    'name'
                );

                $table->string(
                    'email'
                );

                $table->timestamps();
            }
        );
    }

    public function down(): void
    {

    }
}
