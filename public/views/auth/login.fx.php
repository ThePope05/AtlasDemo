<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title>Log in · Recipe Book</title>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="/">Recipe Book</a>
    </header>

    <main class="auth-card">
        <h1>Log in</h1>

        @if($errors)
        <ul class="form-errors">
            @foreach($errors as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        <form method="POST" action="/login" class="form">
            <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">

            <label>
                Username
                <input type="text" name="username" value="{{ $old["username"] ?? "" }}" required autofocus>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <button type="submit" class="button">Log in</button>
        </form>

        <p class="auth-switch">No account yet? <a href="/register">Register</a></p>
    </main>
</body>

</html>
