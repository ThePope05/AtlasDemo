<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/style.css">
    <title>Register · Recipe Book</title>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="/">Recipe Book</a>
    </header>

    <main class="auth-card">
        <h1>Create an account</h1>

        @if($errors)
        <ul class="form-errors">
            @foreach($errors as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        <form method="POST" action="/register" class="form">
            <input type="hidden" name="csrf_token" value="{{ \App\Middlewares\CsrfMiddleware::Token() }}">

            <label>
                Username
                <input type="text" name="username" value="{{ $old["username"] ?? "" }}" required autofocus>
            </label>

            <label>
                Email
                <input type="email" name="email" value="{{ $old["email"] ?? "" }}" required>
            </label>

            <label>
                Password
                <input type="password" name="password" minlength="8" required>
            </label>

            <label>
                Confirm password
                <input type="password" name="password_confirmation" minlength="8" required>
            </label>

            <button type="submit" class="button">Register</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="/login">Log in</a></p>
    </main>
</body>

</html>
