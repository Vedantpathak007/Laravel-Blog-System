<!DOCTYPE html>
<html>
<head>

    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">

    <a href="/admin" class="navbar-brand">
        Admin Panel
    </a>

</nav>

<div class="container py-4">

    @yield('content')

</div>

</body>
</html>