<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Laravel') }} Bookstore</title>
  <!-- Fonts -->
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

  <!-- Template CSS -->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('css/product_info.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('css/960.css') }}" />
  <!-- Custom CSS -->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}" />

  <!-- Scripts -->
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  @stack('styles')
</head>

<body>
  <nav id="menu">
    <ul id="nav">
      <li class="home"><a href="{{ url('/') }}">Home</a></li>
      <li class="books"><a href="{{ route('books.index') }}">Books</a></li>
      <li class="login"><a href="{{ route('login') }}">Login</a></li>
      <li class="register"><a href="{{ route('register') }}">Register</a></li>
    </ul>
  </nav>
  <div id="body">
    <header id="header">
      <!-- Header background handled via CSS -->
    </header>
    <section id="main">
      @yield('content')
    </section>
    <footer id="footer">
      <div style="text-align: center;">Copyright 2026 Online Book Store</div>
    </footer>
  </div>
  @stack('scripts')
</body>

</html>