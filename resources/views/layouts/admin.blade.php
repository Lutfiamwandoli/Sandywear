<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Admin</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="d-flex flex-column vh-100">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">SandyWear</a>

            <div class="ms-auto">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
                        <strong>{{ auth()->user()->name }}</strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                        <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="d-flex flex-grow-1">
           <!-- Sidebar -->
<!-- Sidebar -->
<div style="width:220px; background-color:#1f2a49; min-height:100vh; padding:16px 8px; color:white;">

    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}" 
       style="display:flex; align-items:center; gap:8px; padding:10px; margin-bottom:8px; text-decoration:none; font-size:14px; font-weight:500; 
       {{ request()->routeIs('admin.dashboard') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>

    <!-- Pesanan -->
    <a href="{{ route('admin.orders.index') }}" 
       style="display:flex; align-items:center; gap:8px; padding:10px; margin-bottom:8px; text-decoration:none; font-size:14px; font-weight:500; 
       {{ request()->routeIs('admin.orders.*') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
        <i class="bi bi-card-list"></i> Pesanan
    </a>

    <!-- Produk Dropdown -->
    <div style="margin-bottom:8px;">
        <a data-bs-toggle="collapse" href="#produkMenu" role="button"
           aria-expanded="{{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') ? 'true' : 'false' }}"
           aria-controls="produkMenu"
           style="display:flex; align-items:center; justify-content:space-between; padding:10px; text-decoration:none; font-size:14px; font-weight:500; color:#fff;">
            <span style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-tag-fill"></i> Produk
            </span>
            <i class="bi bi-caret-down-fill"></i>
        </a>
        <div class="collapse {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') ? 'show' : '' }}" id="produkMenu" style="margin-left:24px; margin-top:6px;">
            <a href="{{ route('admin.products.index') }}"
               style="display:block; padding:8px; margin-bottom:4px; text-decoration:none; font-size:13px; 
               {{ request()->routeIs('admin.products.*') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
                Produk
            </a>
            <a href="{{ route('admin.categories.index') }}"
               style="display:block; padding:8px; margin-bottom:4px; text-decoration:none; font-size:13px; 
               {{ request()->routeIs('admin.categories.*') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
                Kategori
            </a>
            <a href="{{ route('admin.reviews.index') }}"
               style="display:block; padding:8px; margin-bottom:4px; text-decoration:none; font-size:13px; 
               {{ request()->routeIs('admin.reviews.*') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
                Review
            </a>
        </div>
    </div>

    <!-- Pelanggan -->
    <a href="{{ route('admin.customers.index') }}" 
       style="display:flex; align-items:center; gap:8px; padding:10px; margin-bottom:8px; text-decoration:none; font-size:14px; font-weight:500; 
       {{ request()->routeIs('admin.customers.*') ? 'background-color:#fff; color:#1f2a49; border-radius:6px;' : 'color:#fff;' }}">
        <i class="bi bi-people-fill"></i> Pelanggan
    </a>

</div>


            <!-- Page Content -->
            <main class="w-100 p-3 overflow-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
