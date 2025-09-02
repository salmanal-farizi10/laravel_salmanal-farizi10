<!DOCTYPE html>
<html>
<head>
    <title>App</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.min.js') }}"></script>
</head>
<body class="container mt-4">
    <nav class="mb-4">
        <a href="{{ route('rumahsakit.index') }}" class="btn btn-primary">Rumah Sakit</a>
        <a href="{{ route('pasien.index') }}" class="btn btn-success">Pasien</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button class="btn btn-danger">Logout</button>
        </form>
    </nav>
    @yield('content')
</body>
</html>
