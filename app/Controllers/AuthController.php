<?php

namespace App\Controllers;

use App\Models\UserModel;
use Framework\Classes\Mvc\Controller;

class AuthController extends Controller
{
    protected UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function ShowLogin()
    {
        $this->view("auth/login", ["errors" => [], "old" => []]);
    }

    public function Login()
    {
        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        $user = $this->users->FindByCredentials($username, $password);

        if ($user === null) {
            $this->view("auth/login", [
                "errors" => ["Invalid username or password."],
                "old" => ["username" => $username],
            ]);
            return;
        }

        $this->signIn($user);
        $this->redirect("/");
    }

    public function ShowRegister()
    {
        $this->view("auth/register", ["errors" => [], "old" => []]);
    }

    public function Register()
    {
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $passwordConfirmation = $_POST["password_confirmation"] ?? "";

        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username))
            $errors[] = "Username must be 3-50 characters: letters, numbers or underscores.";

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = "Please enter a valid email address.";

        if (strlen($password) < 8)
            $errors[] = "Password must be at least 8 characters.";

        if ($password !== $passwordConfirmation)
            $errors[] = "Passwords do not match.";

        if (!$errors && $this->users->IsUsernameOrEmailTaken($username, $email))
            $errors[] = "That username or email is already in use.";

        if ($errors) {
            $this->view("auth/register", [
                "errors" => $errors,
                "old" => ["username" => $username, "email" => $email],
            ]);
            return;
        }

        $userId = $this->users->Register($username, $email, $password);

        $this->signIn(["id" => $userId, "username" => $username]);
        $this->redirect("/");
    }

    public function Logout()
    {
        $_SESSION = [];
        session_regenerate_id(true);

        $this->redirect("/");
    }

    private function signIn(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION["user"] = [
            "id" => (int) $user["id"],
            "username" => $user["username"],
        ];
    }
}
