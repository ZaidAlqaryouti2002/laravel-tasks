@extends('layouts.admin')
@section('title','Order Details')
@section('content')<h1 class="h3">Order Details</h1><div class="card"><div class="card-body"><p>Order number: {{ $order->order_number }}</p><p>User ID: {{ $order->user_id }}</p><p>Total: {{ $order->total }}</p><p>Status: {{ $order->status }}</p><p>Shipping address: {{ $order->shipping_address }}</p><a class="btn btn-warning" href="{{ route('orders.edit',$order->id) }}">Edit</a> <a class="btn btn-secondary" href="{{ route('orders.index') }}">Back</a></div></div>@endsection
