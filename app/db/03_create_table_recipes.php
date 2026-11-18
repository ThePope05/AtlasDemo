<?php

use Libraries\Classes\Database\SchemaBuilder;

return new class {

    public function Up(SchemaBuilder $schema): void
    {
        $schema->create("recipes", [
            "id" => [
                "type" => "int",
                "unsigned",
                "auto_increment",
                "primary",
            ],
            "user_id" => [
                "type" => "int",
                "unsigned",
                "not_null",
                "foreign" => [
                    "table" => "users",
                    "column" => "id",
                    "on_delete" => "cascade",
                ],
            ],
            "category_id" => [
                "type" => "int",
                "unsigned",
                "foreign" => [
                    "table" => "categories",
                    "column" => "id",
                    "on_delete" => "set null",
                ],
            ],
            "title" => [
                "type" => "varchar",
                "length" => 150,
                "not_null",
            ],
            "description" => [
                "type" => "text",
            ],
            "instructions" => [
                "type" => "text",
                "not_null",
            ],
            "prep_time_minutes" => [
                "type" => "int",
                "unsigned",
            ],
            "servings" => [
                "type" => "int",
                "unsigned",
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
        $schema->drop("recipes");
    }
};
