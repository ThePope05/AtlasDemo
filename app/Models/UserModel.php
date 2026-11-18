<?php

namespace App\Models;

use Libraries\Classes\Mvc\Model;

class UserModel extends Model
{
    protected string $table = "users";

    protected array $fillable = ["username", "email", "password_hash"];

    public function FindById(int $id): ?array
    {
        return $this->db->table($this->table)
            ->select("id", "username", "email", "created_at")
            ->where("id", $id)
            ->first();
    }

    public function FindByUsername(string $username): ?array
    {
        return $this->db->table($this->table)
            ->where("username", $username)
            ->first();
    }

    public function IsUsernameOrEmailTaken(string $username, string $email): bool
    {
        $usernameCount = $this->db->table($this->table)->where("username", $username)->count();
        $emailCount = $this->db->table($this->table)->where("email", $email)->count();

        return $usernameCount > 0 || $emailCount > 0;
    }

    public function Register(string $username, string $email, string $password): int
    {
        return $this->db->table($this->table)->insert([
            "username" => $username,
            "email" => $email,
            "password_hash" => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function FindByCredentials(string $username, string $password): ?array
    {
        $user = $this->FindByUsername($username);

        if ($user === null || !password_verify($password, $user["password_hash"]))
            return null;

        unset($user["password_hash"]);
        return $user;
    }
}
