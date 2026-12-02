<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <aside>
        <h2>Kiddos Admin</h2>
       <ul>
          <li><a href="#">Dashboard</a></li>
          <li><a href="#">Products</a></li>
          <li><a href="#">Orders</a></li>
       </ul>
    </aside>

    <main>
      @yield('content');
    </main>
    
</body>
</html>