<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Task1</title>
</head>
<body>


    <h1>Hello {{ $name }}</h1>

    <h2>Colors List</h2>
       
      <ul>
        @foreach ($colors as $color)
          <li>{{ $color }}</li>
        @endforeach
      </ul>

    <h2>Products List</h2>

     @foreach ($products as $product)
     <h3>{{ $product['name'] }}</h3>
     <p>{{ $product['price'] }}</p>
     @endforeach

</body>
</html>