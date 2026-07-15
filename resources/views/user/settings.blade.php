@extends('layouts.user')

@section('title', 'Settings')
@section('page-title', 'Account Settings')

@section('page-content')
<div class="settings-container">

  <!-- Profile Section -->
  <div class="card">
    <h2>Profile Information</h2>
    <form method="POST" action="{{ route('user.updateProfile') }}">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $user->name) }}"
               placeholder="Your full name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               value="{{ $user->email }}"
               placeholder="you@example.com" readonly>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone"
               placeholder="+961 70 000 000"
               value="{{ old('phone', $user->phone) }}">
      </div>

      <button type="submit">Save Changes</button>

      @if (session('success_profile'))
        <p class="success-msg">{{ session('success_profile') }}</p>
      @endif
    </form>
  </div>

  <!-- Password Section -->
  <div class="card">
  <h2>Change Password</h2>
  <form method="POST" action="{{ route('user.updatePassword') }}" id="passwordForm" novalidate>
    @csrf
    @method('PUT')

    <div class="form-group">
      <label for="current_password">Current Password</label>
      <input type="password" id="current_password"
             name="current_password"
             placeholder="Enter current password"
             minlength="6"
             required>
    </div>

    <div class="form-group">
      <label for="new_password">New Password</label>
      <input type="password" id="new_password"
             name="new_password"
             placeholder="Enter new password"
             minlength="8"
             required>
    </div>

    <div class="form-group">
      <label for="new_password_confirmation">Confirm New Password</label>
      <input type="password" id="new_password_confirmation"
             name="new_password_confirmation"
             placeholder="Re-enter new password"
             minlength="8"
             required>
    </div>

    <button type="submit">Update Password</button>

    @if (session('success_password'))
      <p class="success-msg">{{ session('success_password') }}</p>
    @endif
    @if (session('error_password'))
      <p class="error-msg">{{ session('error_password') }}</p>
    @endif


  </form>
</div>
</div>

<style>
  .settings-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
  }

  .card {
    background: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  }

  h2 {
    font-size: 18px;
    margin-bottom: 20px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
  }

  label {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 6px;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"] {
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 10px;
    font-size: 14px;
  }

  button {
    background-color: #2563eb;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    width: 100%;
  }

  button:hover {
    background-color: #1e40af;
  }

  .checkbox-group label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
  }

  input[type="checkbox"] {
    width: 16px;
    height: 16px;
  }

  .success-msg {
    color: #065f46;
    background: #d1fae5;
    padding: 8px;
    border-radius: 5px;
    margin-top: 10px;
  }

  .error-msg {
    color: #991b1b;
    background: #fee2e2;
    padding: 8px;
    border-radius: 5px;
    margin-top: 10px;
  }

  .toast {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #dc2626;
  color: #fff;
  padding: 12px 16px;
  border-radius: 6px;
  font-size: 14px;
  opacity: 0;
  transform: translateY(-10px);
  transition: all 0.3s ease;
  z-index: 9999;
}
.toast.show {
  opacity: 1;
  transform: translateY(0);
}
.toast.success {
  background: #16a34a;
}

  @media (max-width: 900px) {
    .settings-container {
      grid-template-columns: 1fr;
    }
  }

</style>

<script>
function showToast(message, type = "error") {
  const toast = document.createElement("div");
  toast.className = `toast ${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  setTimeout(() => toast.classList.add("show"), 100);
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 400);
  }, 3000);
}

document.getElementById('passwordForm').addEventListener('submit', function(e) {
  const current = document.getElementById('current_password').value.trim();
  const newPass = document.getElementById('new_password').value.trim();
  const confirm = document.getElementById('new_password_confirmation').value.trim();

  if (!current || !newPass || !confirm) {
    e.preventDefault();
    showToast("All fields are required.");
    return false;
  }

  if (newPass.length < 8) {
    e.preventDefault();
    showToast("New password must be at least 8 characters long.");
    return false;
  }

  if (newPass !== confirm) {
    e.preventDefault();
    showToast("New passwords do not match.");
    return false;
  }

  if (newPass === current) {
    e.preventDefault();
    showToast("New password cannot be the same as current password.");
    return false;
  }

  showToast("Updating password...", "success");
});
</script>
@endsection
