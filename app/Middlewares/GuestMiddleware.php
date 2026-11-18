<?php

namespace App\Middlewares;

use Libraries\Classes\Routing\Middleware;

class GuestMiddleware extends Middleware
{
    public function Handle(): bool
    {
        return !isset($_SESSION["user"]);
    }

    public function OnDeny(): void
    {
        $this->redirect("/");
        exit;
    }
}
