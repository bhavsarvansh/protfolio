<!DOCTYPE html>
<html>
<head>
    <title>Open Account</title>
    <link rel="stylesheet" href="{{ asset('css/bank.css') }}">
</head>
<body>

<div class="box">
    <h2>📝 Open Bank Account</h2>

    <form method="POST" action="/open-account">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="number" name="balance" placeholder="Initial Balance" required>
        <input type="password" name="password" placeholder="Password" required>

        <button>Create Account</button>
    </form>

    <a href="/login">⬅ Back to Login</a>
</div>

</body>
</html>
