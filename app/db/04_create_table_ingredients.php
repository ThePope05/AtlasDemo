<?php

use Framework\Classes\Database\SchemaBuilder;

return new class {

    public function Up(SchemaBuilder $schema): void
    {
        $schema->create("ingredients", [
            "id" => [
                "type" => "int",
                "unsigned",
                "auto_increment",
                "primary",
            ],
            "recipe_id" => [
                "type" => "int",
                "unsigned",
                "not_null",
                "foreign" => [
                    "table" => "recipes",
                    "column" => "id",
                    "on_delete" => "cascade",
                ],
            ],
            "name" => [
                "type" => "varchar",
                "length" => 100,
                "not_null",
            ],
            "quantity" => [
                "type" => "decimal",
                "precision" => "8,2",
            ],
            "unit" => [
                "type" => "varchar",
                "length" => 20,
            ],
        ]);
    }

    public function Down(SchemaBuilder $schema)
    {
        $schema->drop("ingredients");
    }
};
