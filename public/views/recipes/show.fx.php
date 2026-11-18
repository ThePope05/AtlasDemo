<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title>{{ $recipe["title"] }} · Recipe Book</title>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="/">Recipe Book</a>
        <nav>
            @if($currentUser)
            <a href="/recipes/mine">My recipes</a>
            <a href="/recipes/create" class="button">New recipe</a>
            <form method="POST" action="/logout" class="inline-form">
                <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">
                <button type="submit" class="link-button">Log out {{ $currentUser["username"] }}</button>
            </form>
            @else
            <a href="/login">Log in</a>
            <a href="/register" class="button">Register</a>
            @endif
        </nav>
    </header>

    <main class="page recipe-detail">
        <span class="recipe-category">{{ $recipe["category"] ?? "Uncategorised" }}</span>
        <h1>{{ $recipe["title"] }}</h1>
        <p class="recipe-meta">by {{ $recipe["author"] }}</p>

        @if($recipe["description"])
        <p class="recipe-description">{{ $recipe["description"] }}</p>
        @endif

        <dl class="recipe-facts">
            @if($recipe["prep_time_minutes"])
            <div>
                <dt>Prep time</dt>
                <dd>{{ $recipe["prep_time_minutes"] }} min</dd>
            </div>
            @endif
            @if($recipe["servings"])
            <div>
                <dt>Servings</dt>
                <dd>{{ $recipe["servings"] }}</dd>
            </div>
            @endif
        </dl>

        <section>
            <h2>Ingredients</h2>
            <ul class="ingredient-list">
                @foreach($ingredients as $ingredient)
                <li>
                    @if($ingredient["quantity"] !== null)
                    <strong>{{ rtrim(rtrim($ingredient["quantity"], "0"), ".") }} {{ $ingredient["unit"] ?? "" }}</strong>
                    @endif
                    {{ $ingredient["name"] }}
                </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2>Instructions</h2>
            <p class="recipe-instructions">{{ $recipe["instructions"] }}</p>
        </section>

        @if($isOwner)
        <div class="owner-actions">
            <a href="/recipes/edit/{{ $recipe["id"] }}" class="button">Edit recipe</a>
            <form method="POST" action="/recipes/delete/{{ $recipe["id"] }}" class="inline-form">
                <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">
                <button type="submit" class="button danger">Delete recipe</button>
            </form>
        </div>
        @endif
    </main>
</body>

</html>
