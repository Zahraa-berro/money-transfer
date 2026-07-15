<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up Adventure</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* ===== Scrollbar Hidden but Scroll Allowed ===== */
    html, body {
      height: 100%;
      font-family: 'Inter', sans-serif;
      overflow-y: auto;
      overflow-x: hidden;
      -ms-overflow-style: none;  /* IE, Edge */
      scrollbar-width: none;     /* Firefox */
    }
    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
      display: none; /* ✅ Chrome, Safari, Edge */
    }

    /* ===== Button Gradient ===== */
    .btn-gradient {
      background: linear-gradient(135deg, #7d44c4 0%, #4c2f8b 100%);
      box-shadow: 0 6px 20px rgba(125, 68, 196, 0.45);
      transition: all 0.3s ease;
    }
    .btn-gradient:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(125, 68, 196, 0.6);
    }

    /* ===== Backgrounds ===== */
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

    /* ===== Card ===== */
    .form-card {
      background: rgba(41, 29, 88, 0.75);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.05);
      border-radius: 1.5rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
      padding: 3rem 2rem;
    }

    .error-text {
      color: #f87171;
      font-size: 0.85rem;
      margin-top: 0.3rem;
      display: none;
    }

    @media (max-width: 768px) {
      .illustration-bg { min-height: 250px; }
      .form-card { padding: 2rem 1.5rem; }
    }
  </style>
</head>

<body class="bg-primary-dark">
  <div class="flex flex-col md:flex-row min-h-screen">
    <!-- LEFT SIDE -->
    <div class="md:w-1/2 w-full bg-primary-dark p-10 md:p-16 flex flex-col justify-between illustration-bg">
      <div class="flex-grow"></div>
      <h1 class="text-3xl md:text-5xl font-extrabold text-white z-20">
        <span class="block">JOIN THE</span>
        <span class="block text-purple-400 tracking-wider mt-1">ADVENTURE NOW!</span>
      </h1>
    </div>

    <!-- RIGHT SIDE -->
    <div class="md:w-1/2 w-full p-8 md:p-16 lg:p-24 flex items-center justify-center bg-secondary-dark">
      <div class="w-full max-w-sm form-card">
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-10 text-center">SIGN UP</h2>

        <form id="signupForm" method="POST" action="{{ route('register') }}" autocomplete="off" novalidate>
          @csrf
          <input type="text" name="fakeuser" autocomplete="off" style="display:none">
          <input type="password" name="fakepass" autocomplete="new-password" style="display:none">

          <!-- Full Name -->
          <div class="mb-4">
            <label for="fullname" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
            <input type="text" id="fullname" name="fullname" pattern="^[A-Za-zÀ-ÿ\s\-]{2,100}$"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              placeholder="John Doe" required />
            <p class="error-text">Full name must be at least 2 letters.</p>
          </div>

          <!-- Email -->
          <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
            <input type="email" id="email" name="email" pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              placeholder="you@example.com" required />
            <p class="error-text" id="email-error">Please enter a valid email address.</p>
          </div>

          <!-- Password -->
          <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
            <input type="password" id="password" name="password"
              pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{6,}$"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              placeholder="At least 6 chars, letters & numbers" required />
            <p class="error-text">Password must include letters and numbers (min 6 chars).</p>
          </div>

          <!-- Gender -->
          <div class="mb-4">
            <label for="gender" class="block text-sm font-medium text-gray-300 mb-2">Gender</label>
            <select id="gender" name="gender"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              required>
              <option value="" disabled selected>Select your gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
            </select>
            <p class="error-text">Please select your gender.</p>
          </div>

          <!-- Date of Birth -->
          <div class="mb-4">
            <label for="dob" class="block text-sm font-medium text-gray-300 mb-2">Date of Birth</label>
            <input type="date" id="dob" name="dob" max="{{ now()->subYears(10)->toDateString() }}"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              required />
            <p class="error-text">You must be at least 10 years old.</p>
          </div>

          <!-- Lebanese Phone -->
          <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Lebanese Phone Number</label>
            <input type="tel" id="phone" name="phone" pattern="^\+961[0-9]{7,8}$"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500"
              placeholder="+961XXXXXXXX" required />
            <p class="error-text">Phone must start with +961 and have 7–8 digits after.</p>
          </div>

          <!-- Country -->
          <div class="mb-6">
            <label for="country" class="block text-sm font-medium text-gray-300 mb-2">Country</label>
            <select id="country" name="country"
              class="w-full p-3 bg-form-input text-white rounded-xl border-transparent focus:ring-purple-500" required>
              <option value="" disabled selected>Select your country</option>
              <option value="Lebanon">Lebanon</option>
              <option value="Jordan">Jordan</option>
              <option value="Syria">Syria</option>
              <option value="Egypt">Egypt</option>
              <option value="Saudi Arabia">Saudi Arabia</option>
              <option value="United Arab Emirates">United Arab Emirates</option>
              <option value="Other">Other</option>
            </select>
            <p class="error-text">Please select your country.</p>
          </div>

          <button type="submit"
            class="w-full py-3 text-white font-bold rounded-xl btn-gradient hover:opacity-90 transition duration-200">
            Register
          </button>
        </form>

        <div class="text-center my-6 text-sm text-gray-400">Or continue with</div>

        <div class="space-y-4">
          <a href="{{ route('google.redirect') }}"
            class="w-full py-3 flex items-center justify-center space-x-2 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-100 transition duration-200">
            <img src="{{ asset('images/google.png') }}" alt="Google" class="w-5 h-5 object-contain">
            <span>Continue with Google</span>
          </a>
        </div>

        <p class="text-xs text-center text-gray-500 mt-6">
          By registering, you agree to our
          <a href="#" class="text-gray-400 hover:text-white">Terms and Conditions</a>.
        </p>

        <p class="text-xs text-center text-gray-500 mt-4">
          Already have an account?
          <a href="{{ route('login') }}" class="text-gray-400 hover:text-white">Sign in here</a>.
        </p>
      </div>
    </div>
  </div>

  <!-- ✅ Real-time Email Uniqueness Check -->
  <script>
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('email-error');

    emailInput.addEventListener('blur', async function () {
      const email = emailInput.value.trim();
      if (!email) return;

      const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      if (!valid) return;

      try {
        // ✅ fixed route name
        const res = await fetch(`/check-email-unique?email=${encodeURIComponent(email)}`);
        const data = await res.json();

        if (data.exists) {
          emailInput.setCustomValidity('Email already exists');
          emailError.textContent = 'This email is already registered. Please log in instead.';
          emailError.style.display = 'block';
        } else {
          emailInput.setCustomValidity('');
          emailError.textContent = 'Please enter a valid email address.';
          emailError.style.display = 'none';
        }
      } catch (err) {
        console.error('Email check failed:', err);
      }
    });
  </script>

  <!-- Validation Script -->
  <script>
    const form = document.getElementById("signupForm");
    form.addEventListener("submit", function (e) {
      let valid = true;
      const fields = form.querySelectorAll("input, select");

      fields.forEach((field) => {
        const errorText = field.parentElement.querySelector(".error-text");
        if (errorText) errorText.style.display = "none";

        if (!field.checkValidity()) {
          valid = false;
          if (errorText) errorText.style.display = "block";
        }

        if (field.id === "dob" && field.value) {
          const dob = new Date(field.value);
          const age = new Date().getFullYear() - dob.getFullYear();
          if (age < 10) {
            valid = false;
            const err = field.parentElement.querySelector(".error-text");
            if (err) err.style.display = "block";
          }
        }
      });

      if (!valid) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: "smooth" });
      }
    });
  </script>
</body>
</html>
