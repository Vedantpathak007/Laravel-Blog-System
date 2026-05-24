<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="/admin/dashboard" class="navbar-brand">
Admin Panel
</a>

<form action="/logout" method="POST">

@csrf

<button class="btn btn-light">
Logout
</button>

</form>

</div>

</nav>

<div class="container py-5">

@yield('content')

</div>

</body>
</html>