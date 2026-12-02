<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\IngredientModel;
use App\Models\RecipeModel;
use Framework\Classes\Mvc\Controller;

class RecipeController extends Controller
{
    protected RecipeModel $recipes;
    protected IngredientModel $ingredients;
    protected CategoryModel $categories;

    public function __construct()
    {
        $this->recipes = new RecipeModel();
        $this->ingredients = new IngredientModel();
        $this->categories = new CategoryModel();
    }

    public function Index()
    {
        $categoryId = $this->toPositiveInt($_GET["category"] ?? null);

        $recipes = $categoryId === null
            ? $this->recipes->GetAll()
            : $this->recipes->GetByCategory($categoryId);

        $this->view("recipes/index", [
            "recipes" => $recipes,
            "categories" => $this->categories->GetAll(),
            "selectedCategoryId" => $categoryId,
            "currentUser" => $this->currentUser(),
        ]);
    }

    public function Mine()
    {
        $this->view("recipes/mine", [
            "recipes" => $this->recipes->GetByUser($this->currentUser()["id"]),
            "currentUser" => $this->currentUser(),
        ]);
    }

    public function Show(?string $id = null)
    {
        $recipe = $this->findRecipeOrFail($id);
        if ($recipe === null)
            return;

        $currentUser = $this->currentUser();

        $this->view("recipes/show", [
            "recipe" => $recipe,
            "ingredients" => $this->ingredients->GetByRecipe($recipe["id"]),
            "isOwner" => $currentUser !== null && $currentUser["id"] === (int) $recipe["user_id"],
            "currentUser" => $currentUser,
        ]);
    }

    public function Create()
    {
        $this->renderForm(null, $this->emptyFormValues(), []);
    }

    public function Store()
    {
        [$values, $errors] = $this->validatedFormValues();

        if ($errors) {
            $this->renderForm(null, $values, $errors);
            return;
        }

        $recipeId = $this->recipes->Create([
            ...$this->recipeColumns($values),
            "user_id" => $this->currentUser()["id"],
        ]);
        $this->ingredients->ReplaceForRecipe($recipeId, $values["ingredients"]);

        $this->redirect("/recipes/$recipeId");
    }

    public function Edit(?string $id = null)
    {
        $recipe = $this->findOwnedRecipeOrFail($id);
        if ($recipe === null)
            return;

        $values = [
            ...$recipe,
            "ingredients" => $this->ingredients->GetByRecipe($recipe["id"]),
        ];

        $this->renderForm($recipe["id"], $values, []);
    }

    public function Update(?string $id = null)
    {
        $recipe = $this->findOwnedRecipeOrFail($id);
        if ($recipe === null)
            return;

        [$values, $errors] = $this->validatedFormValues();

        if ($errors) {
            $this->renderForm($recipe["id"], $values, $errors);
            return;
        }

        $this->recipes->Update($recipe["id"], $this->recipeColumns($values));
        $this->ingredients->ReplaceForRecipe($recipe["id"], $values["ingredients"]);

        $this->redirect("/recipes/{$recipe["id"]}");
    }

    public function Delete(?string $id = null)
    {
        $recipe = $this->findOwnedRecipeOrFail($id);
        if ($recipe === null)
            return;

        $this->recipes->Delete($recipe["id"]);

        $this->redirect("/recipes/mine");
    }

    private function renderForm(?int $recipeId, array $values, array $errors): void
    {
        $this->view("recipes/form", [
            "recipeId" => $recipeId,
            "values" => $values,
            "errors" => $errors,
            "categories" => $this->categories->GetAll(),
            "currentUser" => $this->currentUser(),
        ]);
    }

    private function emptyFormValues(): array
    {
        return [
            "title" => "",
            "description" => "",
            "instructions" => "",
            "category_id" => null,
            "prep_time_minutes" => null,
            "servings" => null,
            "ingredients" => [],
        ];
    }

    private function validatedFormValues(): array
    {
        $values = [
            "title" => trim($_POST["title"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "instructions" => trim($_POST["instructions"] ?? ""),
            "category_id" => $this->toPositiveInt($_POST["category_id"] ?? null),
            "prep_time_minutes" => $this->toPositiveInt($_POST["prep_time_minutes"] ?? null),
            "servings" => $this->toPositiveInt($_POST["servings"] ?? null),
            "ingredients" => $this->ingredientsFromPost(),
        ];

        $errors = [];

        if ($values["title"] === "" || mb_strlen($values["title"]) > 150)
            $errors[] = "Title is required and can be at most 150 characters.";

        if ($values["instructions"] === "")
            $errors[] = "Instructions are required.";

        if ($values["category_id"] !== null && $this->categories->FindById($values["category_id"]) === null)
            $errors[] = "Please choose an existing category.";

        if (!$values["ingredients"])
            $errors[] = "Add at least one ingredient.";

        foreach ($values["ingredients"] as $ingredient) {
            if ($ingredient["quantity"] !== null && !is_numeric($ingredient["quantity"])) {
                $errors[] = "Ingredient quantities must be numbers.";
                break;
            }
        }

        return [$values, $errors];
    }

    private function ingredientsFromPost(): array
    {
        $names = (array) ($_POST["ingredient_name"] ?? []);
        $quantities = (array) ($_POST["ingredient_quantity"] ?? []);
        $units = (array) ($_POST["ingredient_unit"] ?? []);

        $ingredients = [];

        foreach ($names as $index => $name) {
            $name = trim((string) $name);
            if ($name === "")
                continue;

            $quantity = trim((string) ($quantities[$index] ?? ""));
            $unit = trim((string) ($units[$index] ?? ""));

            $ingredients[] = [
                "name" => mb_substr($name, 0, 100),
                "quantity" => $quantity === "" ? null : $quantity,
                "unit" => $unit === "" ? null : mb_substr($unit, 0, 20),
            ];
        }

        return $ingredients;
    }

    private function recipeColumns(array $values): array
    {
        return [
            "title" => $values["title"],
            "description" => $values["description"] === "" ? null : $values["description"],
            "instructions" => $values["instructions"],
            "category_id" => $values["category_id"],
            "prep_time_minutes" => $values["prep_time_minutes"],
            "servings" => $values["servings"],
        ];
    }

    private function findRecipeOrFail(?string $id): ?array
    {
        $recipeId = $this->toPositiveInt($id);
        $recipe = $recipeId === null ? null : $this->recipes->FindById($recipeId);

        if ($recipe === null) {
            $this->renderError(404, "Oops, this recipe can't be found!");
            return null;
        }

        $recipe["id"] = (int) $recipe["id"];
        return $recipe;
    }

    private function findOwnedRecipeOrFail(?string $id): ?array
    {
        $recipe = $this->findRecipeOrFail($id);
        if ($recipe === null)
            return null;

        if (!$this->recipes->IsOwnedBy($recipe["id"], $this->currentUser()["id"])) {
            $this->renderError(403, "Oops, you can only change your own recipes!");
            return null;
        }

        return $recipe;
    }

    private function renderError(int $code, string $message): void
    {
        http_response_code($code);
        $this->view("ErrorPage", ["code" => (string) $code, "msg" => $message]);
    }

    private function currentUser(): ?array
    {
        return $_SESSION["user"] ?? null;
    }

    private function toPositiveInt(mixed $value): ?int
    {
        if (!is_string($value) || !ctype_digit($value) || (int) $value < 1)
            return null;

        return (int) $value;
    }
}
