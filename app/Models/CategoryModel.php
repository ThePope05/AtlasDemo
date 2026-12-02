<?php

namespace App\Models;

use Framework\Classes\Mvc\Model;

class CategoryModel extends Model
{
    protected string $table = "categories";

    protected array $fillable = ["name"];

    public function GetAll(): array
    {
        return $this->db->table($this->table)
            ->orderBy("name")
            ->get();
    }

    public function FindById(int $id): ?array
    {
        return $this->db->table($this->table)
            ->where("id", $id)
            ->first();
    }

    public function Create(array $data): int
    {
        return $this->db->table($this->table)->insert($this->OnlyFillable($data));
    }
}
