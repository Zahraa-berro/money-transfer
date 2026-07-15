<!DOCTYPE html>
<html>
<head>
  <title>Welcome!</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-900 text-white">
  <div class="text-center">
    <h1 class="text-4xl font-bold mb-4">🎉 Welcome, {{ $name }}!</h1>
    <p class="text-lg">Your account has been created successfully.</p>
    <a href="{{ route('login') }}" class="mt-6 inline-block bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
      Go to Login
    </a>
  </div>
</body>
</html>
