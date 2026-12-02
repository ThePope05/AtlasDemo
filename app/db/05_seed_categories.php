<?php

use Framework\Classes\Database\SchemaBuilder;

return new class {

    public function Up(SchemaBuilder $schema): void
    {
        $schema->insert("categories", [
            ["name" => "Breakfast"],
            ["name" => "Lunch"],
            ["name" => "Dinner"],
            ["name" => "Soups"],
            ["name" => "Salads"],
            ["name" => "Desserts"],
            ["name" => "Baking"],
            ["name" => "Drinks"],
        ]);
    }
};
