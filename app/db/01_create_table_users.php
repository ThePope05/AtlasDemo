<?php

use Libraries\Classes\Database\SchemaBuilder;

return new class {

    public function Up(SchemaBuilder $schema): void
    {
        $schema->create("users", [
            "id" => [
                "type" => "int",
                "unsigned",
                "auto_increment",
                "primary",
            ],
            "username" => [
                "type" => "varchar",
                "length" => 50,
                "not_null",
                "unique",
            ],
            "email" => [
                "type" => "varchar",
                "length" => 255,
                "not_null",
                "unique",
            ],
            "password_hash" => [
                "type" => "varchar",
                "length" => 255,
                "not_null",
            ],
            "created_at" => [
                "type" => "datetime",
                "not_null",
                "default" => "CURRENT_TIMESTAMP",
            ],
        ]);
    }

    public function Down(SchemaBuilder $schema)
    {
        $schema->drop("users");
    }
};
