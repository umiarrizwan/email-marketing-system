<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">


<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'Laravel Admin') }}</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
    }
    #sidebar {
        min-height: 100vh;
        width: 220px;
        background-color: #0f0f0f; /* Dark sidebar */
        color: white;
    }
    .sidebar-link {
        color: #ddd;
        padding: 10px 15px;
        display: block;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 5px;
    }
    .sidebar-link.active, .sidebar-link:hover {
        background-color: #0d6efd;
        color: white !important;
    }
    .main-content {
        height: 100vh;
        overflow-y: auto;
        background-color: #f8f9fa;
    }
    .navbar-dark-custom {
        background-color: #0f0f0f;
    }
</style>
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <nav id="sidebar" class="d-flex flex-column p-3">
        <div class="text-center mb-4">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold">{{ config('app.name', 'Admin') }}</a>
        </div>
<center> <h3> Admin Panel</h3> </center>
        <ul class="nav flex-column mb-auto">

            
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            </li>
          
            <li>
                <a href="{{ route('admin.recipients.index') }}" class="sidebar-link {{ request()->routeIs('admin.recipients.*') ? 'active' : '' }}">Users</a>
            </li>
            <li>
                <a href="{{ route('admin.templates.index') }}" class="sidebar-link {{ request()->routeIs('admin.templates.*') ? 'active' : '' }}">Templates</a>
            </li>
            <li>
                <a href="{{ route('admin.campaigns.index') }}" class="sidebar-link {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">Campaigns</a>
            </li>
        </ul>

    </nav>

    <!-- Main Content -->
    <div class="flex-grow-1 main-content d-flex flex-column">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-dark-custom shadow-sm border-bottom px-4">
            
            <div class="ms-auto dropdown">
                <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    {{ Auth::check() ? Auth::user()->name : 'Guest' }}
</a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Log Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Page-specific scripts -->
@stack('scripts')
</body>
</html>
