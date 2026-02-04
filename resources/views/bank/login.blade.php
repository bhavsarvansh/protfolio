<!DOCTYPE html>
<html>
<head>
    <title>Bank Login</title>
    <link rel="stylesheet" href="{{ asset('css/bank.css') }}">
</head>
<body>

<div class="box">
    <h2>🏦 Bank Login</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>

    <a href="/open-account">➕ Open New Account</a>
</div>

</body>
</html>
