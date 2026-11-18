<?php

use Libraries\Classes\Database\SchemaBuilder;

return new class {

    public function Up(SchemaBuilder $schema): void
    {
        $schema->create("categories", [
            "id" => [
                "type" => "int",
                "unsigned",
                "auto_increment",
                "primary",
            ],
            "name" => [
                "type" => "varchar",
                "length" => 100,
                "not_null",
                "unique",
            ],
        ]);
    }

    public function Down(SchemaBuilder $schema)
    {
        $schema->drop("categories");
    }
};
