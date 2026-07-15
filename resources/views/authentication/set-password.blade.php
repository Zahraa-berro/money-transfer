<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Set Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-900 to-indigo-800 text-white">

  <div class="bg-purple-800/40 p-10 rounded-2xl w-full max-w-md backdrop-blur-md border border-purple-500 shadow-lg">
    <h1 class="text-3xl font-bold mb-6 text-center">Set Your Password</h1>

    @if (session('error'))
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    @if (session('success'))
      <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('password.set') }}" method="POST" class="space-y-5 text-left">
      @csrf

      <div>
        <label class="block mb-2 font-medium">New Password</label>
        <input type="password" name="password"
               class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
               placeholder="Create a strong password" required>
        @error('password')<p class="text-red-400 text-sm mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block mb-2 font-medium">Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
               placeholder="Re-enter your password" required>
      </div>

      <button type="submit"
              class="w-full bg-purple-600 hover:bg-purple-700 transition px-6 py-3 rounded-xl font-semibold text-white mt-4">
        Save Password
      </button>
    </form>
  </div>

</body>
</html>
