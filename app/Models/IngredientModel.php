<?php

namespace App\Models;

use Framework\Classes\Mvc\Model;

class IngredientModel extends Model
{
    protected string $table = "ingredients";

    protected array $fillable = ["recipe_id", "name", "quantity", "unit"];

    public function GetByRecipe(int $recipeId): array
    {
        return $this->db->table($this->table)
            ->where("recipe_id", $recipeId)
            ->orderBy("id")
            ->get();
    }

    public function ReplaceForRecipe(int $recipeId, array $ingredients): void
    {
        $this->db->table($this->table)
            ->where("recipe_id", $recipeId)
            ->delete();

        foreach ($ingredients as $ingredient) {
            $ingredient["recipe_id"] = $recipeId;
            $this->db->table($this->table)->insert($this->OnlyFillable($ingredient));
        }
    }
}
