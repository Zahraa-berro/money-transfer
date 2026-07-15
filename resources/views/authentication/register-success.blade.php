<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check Your Email</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-900 to-purple-900 flex items-center justify-center min-h-screen text-white">
  <div class="bg-purple-800/40 border border-purple-500 rounded-2xl p-10 text-center max-w-md shadow-2xl">
    <h1 class="text-3xl font-bold mb-4">📩 Check Your Email</h1>
    <p class="text-gray-200 mb-4">
      A verification email has been sent to <strong>{{ $email }}</strong>.
    </p>
    <p class="text-gray-400 mb-6">
      Please check your inbox (and spam folder) to verify your account before logging in.
    </p>
    <a href="{{ route('login') }}" 
       class="inline-block bg-purple-600 hover:bg-purple-700 transition px-6 py-3 rounded-xl font-semibold text-white">
      Go to Login
    </a>
  </div>
</body>
</html>
