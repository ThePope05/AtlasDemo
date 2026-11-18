<?php

use App\Controllers\AuthController;
use App\Controllers\RecipeController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\CsrfMiddleware;
use App\Middlewares\GuestMiddleware;
use Libraries\Classes\Routing\Route;

Route::Get("/", [RecipeController::class, "Index"]);

Route::Get("/login", [AuthController::class, "ShowLogin"], [GuestMiddleware::class]);
Route::Post("/login", [AuthController::class, "Login"], [GuestMiddleware::class, CsrfMiddleware::class]);
Route::Get("/register", [AuthController::class, "ShowRegister"], [GuestMiddleware::class]);
Route::Post("/register", [AuthController::class, "Register"], [GuestMiddleware::class, CsrfMiddleware::class]);
Route::Post("/logout", [AuthController::class, "Logout"], [AuthMiddleware::class, CsrfMiddleware::class]);

Route::Get("/recipes/mine", [RecipeController::class, "Mine"], [AuthMiddleware::class]);
Route::Get("/recipes/create", [RecipeController::class, "Create"], [AuthMiddleware::class]);
Route::Post("/recipes/create", [RecipeController::class, "Store"], [AuthMiddleware::class, CsrfMiddleware::class]);
Route::Get("/recipes/edit", [RecipeController::class, "Edit"], [AuthMiddleware::class]);
Route::Post("/recipes/edit", [RecipeController::class, "Update"], [AuthMiddleware::class, CsrfMiddleware::class]);
Route::Post("/recipes/delete", [RecipeController::class, "Delete"], [AuthMiddleware::class, CsrfMiddleware::class]);
Route::Get("/recipes", [RecipeController::class, "Show"]);
