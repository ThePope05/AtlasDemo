<?php

namespace App\Models;

use Libraries\Classes\Database\QueryBuilder;
use Libraries\Classes\Mvc\Model;

class RecipeModel extends Model
{
    protected string $table = "recipes";

    protected array $fillable = [
        "user_id",
        "category_id",
        "title",
        "description",
        "instructions",
        "prep_time_minutes",
        "servings",
    ];

    public function GetAll(): array
    {
        return $this->selectWithAuthorAndCategory()
            ->orderBy("recipes.created_at", "desc")
            ->get();
    }

    public function GetByCategory(int $categoryId): array
    {
        return $this->selectWithAuthorAndCategory()
            ->where("recipes.category_id", $categoryId)
            ->orderBy("recipes.created_at", "desc")
            ->get();
    }

    public function GetByUser(int $userId): array
    {
        return $this->selectWithAuthorAndCategory()
            ->where("recipes.user_id", $userId)
            ->orderBy("recipes.created_at", "desc")
            ->get();
    }

    public function FindById(int $id): ?array
    {
        return $this->selectWithAuthorAndCategory()
            ->where("recipes.id", $id)
            ->first();
    }

    public function IsOwnedBy(int $recipeId, int $userId): bool
    {
        return $this->db->table($this->table)
            ->where("id", $recipeId)
            ->where("user_id", $userId)
            ->count() > 0;
    }

    public function Create(array $data): int
    {
        return $this->db->table($this->table)->insert($this->OnlyFillable($data));
    }

    public function Update(int $id, array $data): int
    {
        $data = $this->OnlyFillable($data);
        unset($data["user_id"]);

        return $this->db->table($this->table)
            ->where("id", $id)
            ->update($data);
    }

    public function Delete(int $id): int
    {
        return $this->db->table($this->table)
            ->where("id", $id)
            ->delete();
    }

    private function selectWithAuthorAndCategory(): QueryBuilder
    {
        return $this->db->table($this->table)
            ->select("recipes.*", "users.username AS author", "categories.name AS category")
            ->join("users", "users.id", "=", "recipes.user_id")
            ->leftJoin("categories", "categories.id", "=", "recipes.category_id");
    }
}
