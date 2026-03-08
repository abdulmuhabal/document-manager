<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6fb; color: #1f2937; }
        .card { max-width: 460px; margin: 4rem auto; background: #fff; padding: 1.5rem; border-radius: 10px; }
        input { width: 100%; padding: .55rem; margin-top: .35rem; box-sizing: border-box; }
        .field { margin-top: .8rem; }
        .btn { margin-top: 1rem; width: 100%; background: #2563eb; color: white; border: 0; padding: .7rem; border-radius: 6px; cursor: pointer; }
        .error { color: #b91c1c; margin-top: .35rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Login</h1>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label>
                <input type="checkbox" name="remember" value="1" style="width:auto;"> Remember me
            </label>
        </div>

        <button class="btn" type="submit">Sign In</button>
    </form>

    <p style="margin-top:1rem;">No account? <a href="{{ route('register') }}">Create one</a></p>
</div>
</body>
</html>
