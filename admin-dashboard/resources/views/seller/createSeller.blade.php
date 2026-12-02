@extends('layouts.admin')
@section('title','Add Seller')
@section('content')<h1 class="h3">Add Seller</h1><form method="POST" action="{{ route('sellers.store') }}">@csrf
<label class="form-label">User</label><select class="form-select mb-3" name="user_id" required><option value="">Choose user</option>@foreach($users as $user)<option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>@endforeach</select>
<label class="form-label">Name</label><input class="form-control mb-3" name="name" value="{{ old('name') }}" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required><label class="form-label">Phone</label><input class="form-control mb-3" name="phone" value="{{ old('phone') }}"><button class="btn btn-primary">Save</button> <a class="btn btn-secondary" href="{{ route('sellers.index') }}">Cancel</a></form>@endsection
