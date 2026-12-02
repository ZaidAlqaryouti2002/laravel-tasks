<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Admin Panel</a>
        <div class="navbar-nav flex-row flex-wrap gap-2">
            <a class="nav-link" href="{{ route('users.index') }}">Users</a>
            <a class="nav-link" href="{{ route('sellers.index') }}">Sellers</a>
            <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
            <a class="nav-link" href="{{ route('products.index') }}">Products</a>
            <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
            <a class="nav-link" href="{{ route('ordersitem.index') }}">Order Items</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>