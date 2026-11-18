<?php

namespace App\Middlewares;

use Libraries\Classes\Routing\Middleware;

class CsrfMiddleware extends Middleware
{
    public static function Token(): string
    {
        if (!isset($_SESSION["csrf_token"]))
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

        return $_SESSION["csrf_token"];
    }

    public function Handle(): bool
    {
        $submittedToken = $_POST["csrf_token"] ?? null;

        return is_string($submittedToken)
            && isset($_SESSION["csrf_token"])
            && hash_equals($_SESSION["csrf_token"], $submittedToken);
    }

    public function OnDeny(): void
    {
        http_response_code(419);
        $this->view("ErrorPage", [
            "code" => "419",
            "msg" => "Your session expired, please go back and try again.",
        ]);
        exit;
    }
}
