@extends('layouts.main')

@section('extra-css')
<style>
  .layout {
    display: flex;
    height: 100vh;
  }
  .sidebar {
    width: 240px;
    background-color: #111827;
    color: #f9fafb;
    display: flex;
    flex-direction: column;
    padding: 20px;
  }
  .sidebar h2 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 40px;
    text-align: center;
  }
  .sidebar a {
    text-decoration: none;
    color: #d1d5db;
    margin-bottom: 15px;
    display: block;
    padding: 10px;
    border-radius: 6px;
    transition: background 0.2s;
  }
  .sidebar a:hover {
    background-color: #1f2937;
    color: #fff;
  }
  .logout {
    margin-top: auto;
    padding-left: 5px;
  }
  .logout button {
    background: #ef4444;
    border: none;
    color: #fff;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
    width: 50%;
    font-weight: 600;
    transition: background 0.2s;
  }
  .logout button:hover {
    background: #dc2626;
  }
  .content {
    flex: 1;
    background-color: #f9fafb;
    overflow-y: auto;
  }
  .navbar {
    background-color: #fff;
    padding: 15px 25px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .navbar h1 {
    font-size: 20px;
    font-weight: 600;
  }
  .user-info {
    font-size: 14px;
    color: #6b7280;
  }
  .main-content {
    padding: 30px;
  }
</style>
@endsection

@section('content')
<div class="layout">
  <div class="sidebar">
    <h2>Banking</h2>
    <a href="{{ route('user.home') }}">🏠 Dashboard</a>
    <a href="{{ route('user.transfers') }}">💸 Transfers</a>
    <a href="{{ route('user.beneficiaries') }}">👥 Beneficiaries</a>
    <a href="{{ route('user.history') }}">📜 History</a>

    <a href="{{ route('agent.apply') }}" >📝 Apply for Agency</a>

    <a href="{{ route('user.settings') }}">⚙️ Settings</a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">➜] &nbsp;  Logout</button>
        </form>
    </div>
  </div>

  <div class="content">
    <div class="navbar">
      <h1>@yield('page-title')</h1>
      <div class="user-info">Hello, {{ Auth::user()->name ?? 'User' }}</div>
    </div>
    <div class="main-content">
      @yield('page-content')
    </div>
  </div>
</div>
@endsection
