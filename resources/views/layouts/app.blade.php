<!DOCTYPE html>
<html>
<head>
    <title>Sistem Inventaris</title>
    @vite(['resources/js/app.js'])
</head>
<body>
<div class="container mt-4">
    <h3 class="mb-4">Sistem Manajemen Inventaris</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
