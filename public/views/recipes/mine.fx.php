<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title>My recipes · Recipe Book</title>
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
        <h1>My recipes</h1>

        @if($recipes)
        <ul class="recipe-grid">
            @foreach($recipes as $recipe)
            <li class="recipe-card">
                <a href="/recipes/{{ $recipe["id"] }}">
                    <span class="recipe-category">{{ $recipe["category"] ?? "Uncategorised" }}</span>
                    <h2>{{ $recipe["title"] }}</h2>
                    <p>{{ $recipe["description"] ?? "" }}</p>
                </a>
            </li>
            @endforeach
        </ul>
        @else
        <p class="empty-state">You haven't added any recipes yet. <a href="/recipes/create">Add your first one</a>.</p>
        @endif
    </main>
</body>

</html>
