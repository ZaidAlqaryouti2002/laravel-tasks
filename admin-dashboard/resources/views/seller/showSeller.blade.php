@extends('layouts.admin')
@section('title','Seller Details')
@section('content')<h1 class="h3">Seller Details</h1><div class="card"><div class="card-body"><p>Name: {{ $seller->name }}</p><p>Email: {{ $seller->email }}</p><p>User ID: {{ $seller->user_id }}</p><p>Phone: {{ $seller->phone }}</p><a class="btn btn-warning" href="{{ route('sellers.edit',$seller->id) }}">Edit</a> <a class="btn btn-secondary" href="{{ route('sellers.index') }}">Back</a></div></div>@endsection
