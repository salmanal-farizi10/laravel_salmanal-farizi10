<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Login</h3>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control"/>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control"/>
        </div>
        <button class="btn btn-primary">Login</button>
    </form>
</body>
</html>
