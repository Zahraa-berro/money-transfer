<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In Adventure</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', sans-serif; overflow: hidden; }

        .btn-gradient {
            background: linear-gradient(135deg, #7d44c4 0%, #4c2f8b 100%);
            box-shadow: 0 6px 20px rgba(125, 68, 196, 0.45);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(125, 68, 196, 0.6);
        }

        .illustration-bg {
            background-image: linear-gradient(
                    rgba(30, 20, 74, 0.6),
                    rgba(30, 20, 74, 0.9)
                ),
                url('{{ asset('images/Copilot_20251101_233422.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .bg-primary-dark { background-color: #1e144a; }
        .bg-secondary-dark { background-color: #251b52; }
        .bg-form-input { background-color: rgba(56, 40, 111, 0.85); backdrop-filter: blur(8px); }

        input {
            transition: all 0.25s ease-in-out;
            font-size: 0.95rem;
        }
        input:focus {
            border-color: #9d6dfb;
            box-shadow: 0 0 10px rgba(157, 109, 251, 0.5);
        }

        .form-card {
            background: rgba(41, 29, 88, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            padding: 3rem 2rem;
        }

        .social-btn img { transition: transform 0.2s ease; }
        .social-btn:hover img { transform: scale(1.1); }

        @media (max-width: 768px) {
            .illustration-bg { min-height: 250px; }
            .form-card { padding: 2rem 1.5rem; }
        }
    </style>
</head>

<body class="bg-primary-dark hide-scrollbar">
<div class="flex flex-col md:flex-row min-h-screen">

    <!-- LEFT SIDE -->
    <div class="md:w-1/2 w-full relative bg-primary-dark p-10 md:p-16 flex flex-col justify-between overflow-hidden illustration-bg">
        <div class="flex-grow"></div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white z-20">
            <span class="block">SIGN IN TO YOUR</span>
            <span class="block text-purple-400 tracking-wider mt-1">ADVENTURE!</span>
        </h1>
    </div>

    <!-- RIGHT SIDE -->
    <div class="md:w-1/2 w-full p-8 md:p-16 lg:p-24 flex items-center justify-center bg-secondary-dark z-0">
        <div class="w-full max-w-sm form-card">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-10 text-center">SIGN IN</h2>

            <!-- 🧩 Dummy form to block Chrome autofill -->
            <form style="display:none">
                <input type="text" name="fakeusernameremembered">
                <input type="password" name="fakepasswordremembered">
            </form>

            <!-- REAL LOGIN FORM -->
            <form id="loginForm" method="POST" action="{{ route('login.post') }}" autocomplete="off">
                @csrf

                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email address</label>
                <div class="mb-6 relative">
                    <input
                        type="text"
                        id="email"
                        name="email"
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="you@example.com"
                        class="w-full p-3 pl-10 text-white bg-form-input rounded-xl border border-transparent focus:border-purple-500 focus:ring focus:ring-purple-500/50 transition duration-200"
                        required
                    >
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                <div class="mb-6 relative">
                    <input
                        type="text"
                        id="password"
                        name="password"
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="Enter your password"
                        class="w-full p-3 pl-10 text-white bg-form-input rounded-xl border border-transparent focus:border-purple-500 focus:ring focus:ring-purple-500/50 transition duration-200"
                        required
                    >
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 11c0 1.104-.896 2-2 2s-2-.896-2-2 .896-2 2-2 2 .896 2 2zM20 12c0 4.418-3.582 8-8 8S4 16.418 4 12 7.582 4 12 4s8 3.582 8 8z"/>
                    </svg>
                </div>

                <div id="loginMessage" class="text-sm text-center mb-4"></div>

                <button type="submit" class="w-full py-3 text-white font-bold rounded-xl btn-gradient hover:opacity-90 transition duration-200">
                    Sign In
                </button>
            </form>

            <div class="text-center my-6 text-sm text-gray-400">Or continue with</div>

            <div class="space-y-4">
                <a href="{{ route('google.redirect') }}"
                   class="social-btn w-full py-3 flex items-center justify-center space-x-2 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition duration-200">
                    <img src="{{ asset('images/google.png') }}" alt="Google" class="w-5 h-5 object-contain">
                    <span>Continue with Google</span>
                </a>
            </div>

            <p class="text-xs text-center text-gray-500 mt-6">
                By signing in, you agree to our <a href="#" class="text-gray-400 hover:text-white">Terms and Conditions</a>.
            </p>
            <p class="text-xs text-center text-gray-500 mt-4">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-gray-400 hover:text-white">Sign up here</a>
            </p>
        </div>
    </div>
</div>

<!-- ✅ Autofill prevention script -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const email = document.getElementById("email");
    const password = document.getElementById("password");

    // Switch field types *after* Chrome autofill runs
    setTimeout(() => {
        email.setAttribute("type", "email");
        password.setAttribute("type", "password");
    }, 800);

    // Clear Chrome-injected autofill values (if any)
    email.addEventListener("focus", () => {
        if (email.matches(":-webkit-autofill")) email.value = "";
    });
    password.addEventListener("focus", () => {
        if (password.matches(":-webkit-autofill")) password.value = "";
    });
});
</script>

<!-- ✅ Login submit handler -->
<script>
document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const messageBox = document.getElementById('loginMessage');

    messageBox.textContent = "Checking credentials...";
    messageBox.className = "text-sm text-yellow-400 text-center mb-4";

    try {
        const response = await fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
                "Accept": "application/json",
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (response.ok && data.redirect) {
            messageBox.textContent = "✅ Login successful! Redirecting...";
            messageBox.className = "text-sm text-green-400 text-center mb-4";
            setTimeout(() => window.location.href = data.redirect, 1200);
        } else {
            messageBox.textContent = data.message || "❌ Invalid credentials.";
            messageBox.className = "text-sm text-red-400 text-center mb-4";
        }

    } catch (err) {
        messageBox.textContent = "⚠️ Something went wrong. Please try again.";
        messageBox.className = "text-sm text-red-400 text-center mb-4";
    }
});
</script>

</body>
</html>
