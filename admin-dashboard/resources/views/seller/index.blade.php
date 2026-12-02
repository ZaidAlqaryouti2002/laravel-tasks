@extends('layouts.admin')
@section('title','Sellers')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Sellers</h1><a class="btn btn-primary" href="{{ route('sellers.create') }}">Add seller</a></div>
<table class="table table-striped bg-white"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>User ID</th><th>Phone</th><th>Actions</th></tr></thead><tbody>
@forelse($sellers as $seller)<tr><td>{{ $seller->id }}</td><td>{{ $seller->name }}</td><td>{{ $seller->email }}</td><td>{{ $seller->user_id }}</td><td>{{ $seller->phone }}</td><td><a class="btn btn-sm btn-outline-info" href="{{ route('sellers.show',$seller->id) }}">View</a> <a class="btn btn-sm btn-outline-warning" href="{{ route('sellers.edit',$seller->id) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('sellers.destroy',$seller->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6">No sellers found.</td></tr>@endforelse
</tbody></table>@endsection
