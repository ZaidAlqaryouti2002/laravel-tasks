extends('layouts.admin');
@section('title', 'Kiddos Dashboard');

@section('content')
  <h1>Admin Dashboard</h1>

    <div class="stats">

        <div class="card">
            <h3>Total Sales</h3>
            <p>$5,000</p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p>120</p>
        </div>

        <div class="card">
            <h3>Total Products</h3>
            <p>50</p>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <p>85</p>
        </div>

    </div>
@endsection