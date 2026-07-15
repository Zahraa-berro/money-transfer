<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complete Your Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-image: url('{{ asset('images/Copilot_20251101_233422.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: 'Inter', sans-serif;
        }
        .overlay {
            background-color: rgba(30, 10, 70, 0.85);
        }
        input:invalid, select:invalid {
            border: 1px solid #f87171; /* red-400 */
        }
        input:valid, select:valid {
            border: 1px solid #34d399; /* green-400 */
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen text-white overlay px-4">
    <div class="bg-purple-800/40 border border-purple-500 rounded-2xl p-10 text-center max-w-md shadow-2xl w-full backdrop-blur-md">
        <h1 class="text-3xl font-bold mb-6">Complete Your Profile</h1>

        {{-- ✅ Success & Error Messages --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-left">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 🧩 Profile Form --}}
        <form action="{{ route('complete.profile') }}" method="POST" class="space-y-5 text-left" novalidate>
            @csrf

            <!-- 📅 Date of Birth -->
            <div>
                <label class="block mb-2 font-medium">Date of Birth</label>
                <input type="date"
                       name="dob"
                       value="{{ old('dob', $user->dob ?? '') }}"
                       max="{{ now()->subYears(10)->toDateString() }}"
                       class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
                       required>
                <p class="text-sm text-gray-300 mt-1">You must be at least 10 years old.</p>
            </div>

            <!-- 🌍 Country -->
            <div>
                <label class="block mb-2 font-medium">Country</label>
                <input type="text"
                       name="country"
                       placeholder="Enter your country"
                       value="{{ old('country', $user->country ?? '') }}"
                       pattern="^[A-Za-zÀ-ÿ\s\-]+$"
                       title="Only letters, spaces, and hyphens allowed."
                       class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
                       required>
            </div>

            <!-- 📱 Phone -->
            <div>
                <label class="block mb-2 font-medium">Phone Number</label>
                <input type="tel"
                       name="phone"
                       placeholder="+1234567890"
                       value="{{ old('phone', $user->phone ?? '') }}"
                       pattern="^\+?[0-9]{10,15}$"
                       title="Enter a valid phone number with 10–15 digits, optionally starting with +."
                       class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
                       required>
            </div>

            <!-- ⚧ Gender -->
            <div>
                <label class="block mb-2 font-medium">Gender</label>
                <select name="gender"
                        class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500"
                        required>
                    <option value="">Select gender</option>
                    <option value="male" {{ old('gender', $user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

        
            <!-- 🔒 Password (Optional) -->
            <div>
                <label class="block mb-2 font-medium">Set a Password</label>
                <input type="password"
                       name="password"
                       placeholder="Create a password"
                       pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{6,}$"
                       title="Password must be at least 6 characters, include letters and numbers."
                       class="w-full p-3 rounded-lg text-black focus:ring-2 focus:ring-purple-500">
                <p class="text-sm text-gray-300 mt-1">Optional — for manual logins later.</p>
            </div>

            <!-- ✅ Submit -->
            <button type="submit"
                    class="w-full bg-purple-600 hover:bg-purple-700 transition px-6 py-3 rounded-xl font-semibold text-white mt-4">
                Save & Continue
            </button>
        </form>
    </div>

    <script>
        // Live validation highlight
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('input', () => {
                if (el.validity.valid) {
                    el.classList.add('ring-2', 'ring-green-400');
                    el.classList.remove('ring-red-400');
                } else {
                    el.classList.add('ring-2', 'ring-red-400');
                    el.classList.remove('ring-green-400');
                }
            });
        });
    </script>
</body>
</html>
