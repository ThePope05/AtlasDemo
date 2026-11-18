<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    @if($recipeId === null)
    <title>New recipe · Recipe Book</title>
    @else
    <title>Edit recipe · Recipe Book</title>
    @endif
</head>

<body>
    <header class="site-header">
        <a class="brand" href="/">Recipe Book</a>
        <nav>
            <a href="/recipes/mine">My recipes</a>
            <a href="/recipes/create" class="button">New recipe</a>
            <form method="POST" action="/logout" class="inline-form">
                <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">
                <button type="submit" class="link-button">Log out {{ $currentUser["username"] }}</button>
            </form>
        </nav>
    </header>

    <main class="page">
        @if($recipeId === null)
        <h1>New recipe</h1>
        <form method="POST" action="/recipes/create" class="form recipe-form">
        @else
        <h1>Edit recipe</h1>
        <form method="POST" action="/recipes/edit/{{ $recipeId }}" class="form recipe-form">
        @endif
            <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">

            @if($errors)
            <ul class="form-errors">
                @foreach($errors as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <label>
                Title
                <input type="text" name="title" maxlength="150" value="{{ $values["title"] }}" required>
            </label>

            <label>
                Category
                <select name="category_id">
                    <option value="">Uncategorised</option>
                    @foreach($categories as $category)
                    <option value="{{ $category["id"] }}"
                        @if((int) $values["category_id"] === (int) $category["id"])
                        selected
                        @endif
                    >{{ $category["name"] }}</option>
                    @endforeach
                </select>
            </label>

            <label>
                Description
                <textarea name="description" rows="2">{{ $values["description"] ?? "" }}</textarea>
            </label>

            <div class="form-row">
                <label>
                    Prep time (minutes)
                    <input type="number" name="prep_time_minutes" min="1" value="{{ $values["prep_time_minutes"] ?? "" }}">
                </label>

                <label>
                    Servings
                    <input type="number" name="servings" min="1" value="{{ $values["servings"] ?? "" }}">
                </label>
            </div>

            <fieldset class="ingredient-fields">
                <legend>Ingredients</legend>

                <div id="ingredient-rows">
                    @foreach($values["ingredients"] as $ingredient)
                    <div class="ingredient-row">
                        <input type="text" name="ingredient_quantity[]" placeholder="Qty" value="{{ $ingredient["quantity"] ?? "" }}">
                        <input type="text" name="ingredient_unit[]" placeholder="Unit" maxlength="20" value="{{ $ingredient["unit"] ?? "" }}">
                        <input type="text" name="ingredient_name[]" placeholder="Ingredient" maxlength="100" value="{{ $ingredient["name"] }}">
                    </div>
                    @endforeach

                    @for($emptyRow = 0; $emptyRow < 3; $emptyRow++)
                    <div class="ingredient-row">
                        <input type="text" name="ingredient_quantity[]" placeholder="Qty">
                        <input type="text" name="ingredient_unit[]" placeholder="Unit" maxlength="20">
                        <input type="text" name="ingredient_name[]" placeholder="Ingredient" maxlength="100">
                    </div>
                    @endfor
                </div>

                <button type="button" class="link-button" id="add-ingredient-row">+ Add ingredient</button>
            </fieldset>

            <label>
                Instructions
                <textarea name="instructions" rows="8" required>{{ $values["instructions"] }}</textarea>
            </label>

            <div class="form-actions">
                <button type="submit" class="button">Save recipe</button>
                @if($recipeId === null)
                <a href="/recipes/mine">Cancel</a>
                @else
                <a href="/recipes/{{ $recipeId }}">Cancel</a>
                @endif
            </div>
        </form>
    </main>

    <script src="/public/js/app.js"></script>
</body>

</html>
