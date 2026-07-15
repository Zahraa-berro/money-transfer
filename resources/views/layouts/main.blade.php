<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Money Transfer')</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f6f8fa;
      color: #111827;
    }
  </style>
  @yield('extra-css')
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  @yield('content')
  @yield('extra-js')
  @yield('scripts')
</body>
</html>