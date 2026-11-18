<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title>Recipe Book</title>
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

    <main class="page">
        <h1>All recipes</h1>

        <nav class="category-filter">
            @if($selectedCategoryId === null)
            <a href="/" class="chip active">All</a>
            @else
            <a href="/" class="chip">All</a>
            @endif

            @foreach($categories as $category)
            @if($selectedCategoryId === (int) $category["id"])
            <a href="/?category={{ $category["id"] }}" class="chip active">{{ $category["name"] }}</a>
            @else
            <a href="/?category={{ $category["id"] }}" class="chip">{{ $category["name"] }}</a>
            @endif
            @endforeach
        </nav>

        @if($recipes)
        <ul class="recipe-grid">
            @foreach($recipes as $recipe)
            <li class="recipe-card">
                <a href="/recipes/{{ $recipe["id"] }}">
                    <span class="recipe-category">{{ $recipe["category"] ?? "Uncategorised" }}</span>
                    <h2>{{ $recipe["title"] }}</h2>
                    <p>{{ $recipe["description"] ?? "" }}</p>
                    <span class="recipe-meta">by {{ $recipe["author"] }}</span>
                </a>
            </li>
            @endforeach
        </ul>
        @else
        <p class="empty-state">No recipes here yet.</p>
        @endif
    </main>
</body>

</html>
