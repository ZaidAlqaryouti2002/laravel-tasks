@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4"><h1 class="h3">E-Commerce Admin Dashboard</h1><p class="text-muted">Choose a section to manage store records.</p></div>
<div class="row g-3">
    <div class="col-md-4"><a href="{{ route('users.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Users</h5><p class="text-muted mb-0">Manage customer accounts</p></div></div></a></div>
    <div class="col-md-4"><a href="{{ route('sellers.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Sellers</h5><p class="text-muted mb-0">Manage store sellers</p></div></div></a></div>
    <div class="col-md-4"><a href="{{ route('categories.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Categories</h5><p class="text-muted mb-0">Manage product categories</p></div></div></a></div>
    <div class="col-md-4"><a href="{{ route('products.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Products</h5><p class="text-muted mb-0">Manage products and stock</p></div></div></a></div>
    <div class="col-md-4"><a href="{{ route('orders.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Orders</h5><p class="text-muted mb-0">Review customer orders</p></div></div></a></div>
    <div class="col-md-4"><a href="{{ route('ordersitem.index') }}" class="text-decoration-none"><div class="card h-100 shadow-sm"><div class="card-body"><h5>Order Items</h5><p class="text-muted mb-0">Manage products in orders</p></div></div></a></div>
</div>
@endsection