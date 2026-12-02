<h1>Hello, {{ $name }}!</h1>
<p>Welcome from {{ $city ?? "Amman" }}</p>

@isset ($name)
   <h1>Welcome, {{$name}}</h1>
@endisset

@if ($city === "Amman")
  <p>Welcome to the capital of jordan</p>
@elseif ($city === "Zarqa" || $city === "Russeifa")
  <p>Welcom to eastern sahra of jordan</p>
@else
  <p>You Are not from The Capital Of jordan</p>
@endif

@empty($cart)
  <p>Your cart is empty</p>
@else
  <p>You Have {{ count($cart) }} items in your cart</p>
@endempty

@guest
   <p><span class = "user">Welcome Guest !, </span> <a href="/login">Login</a></p>
@else
   <p><span class = "user">Welcome, </span>{{auth()->user()->name}} !</p>
@endguest