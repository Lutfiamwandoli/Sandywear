<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Pesanan</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="orders-page">
    <!-- Header -->
     <header class="home-header">
        <div class="container-responsive">
            <!-- SandyWear Logo -->
            <div class="sandywear-logo">
                <a href="{{ route('home') }}">SandyWear</a>
            </div>

            <!-- Navigation Menu -->
            <nav class="main-navigation">
                <a href="{{ route('home') }}" class="nav-item">Beranda</a>
                @php
                    $categories = \App\Models\Category::all();
                @endphp
                @foreach($categories->take(4) as $category)
                    <a href="{{ route('categories.show', $category) }}" class="nav-item">{{ $category->name }}</a>
                @endforeach
            </nav>

            <!-- Search Bar -->
            <div class="search-container">
                <form class="search-form" method="GET" action="{{ route('products.index') }}">
                    <input type="text" name="search" placeholder="Cari" class="search-input" value="{{ request('search') }}">
                    <button type="submit" class="search-button">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
            </div>

           <!-- User Icons -->
<div class="user-icons" style="display:flex; gap:16px;">
    @auth
        <!-- Profil -->
        <a href="{{ route('profile.edit') }}" class="icon-link account-icon" title="Profil" style="position:relative;">
            <div style="width:40px; height:40px; position:relative;">
                <img src="{{ asset('icons/Account.png') }}" alt="Profil" style="width:100%; height:100%; object-fit:contain; display:block;">
                
            </div>
        </a>

        <!-- Favorit -->
        <a href="{{ route('favorites.index') }}" class="icon-link favorite-icons" title="Favorit">
            <div style="width:40px; height:40px;">
                <img src="{{ asset('icons/Favorite.png') }}" alt="Favorit" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
        </a>

        <!-- Keranjang -->
        <a href="{{ route('cart.index') }}" class="icon-link cart-icon" title="Keranjang">
            <div style="width:40px; height:40px;">
                <img src="{{ asset('icons/Cart.png') }}" alt="Keranjang" style="width:100%; height:100%; object-fit:contain; display:block;">
                @if(auth()->user()->cartItems->count() > 0)
                    <span style="position:absolute; top:-6px; right:-6px; background-color:#ff3b30; color:white; font-size:10px; font-weight:bold; padding:1px 4px; border-radius:50%; line-height:1;">
                        {{ auth()->user()->cartItems->count() }}
                    </span>
                @endif
            </div>
        </a>
    @else
        <!-- Guest -->
        <a href="{{ route('login') }}" class="icon-link account-icon" title="Masuk">
            <div style="width:40px; height:40px;">
                <img src="{{ asset('icons/Account.png') }}" alt="Masuk" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
        </a>
        <a href="{{ route('login') }}" class="icon-link favorite-icon" title="Favorit">
            <div style="width:40px; height:40px;">
                <img src="{{ asset('icons/Favorite.png') }}" alt="Favorit" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
        </a>
        <a href="{{ route('login') }}" class="icon-link cart-icon" title="Keranjang">
            <div style="width:40px; height:40px;">
                <img src="{{ asset('icons/Cart.png') }}" alt="Keranjang" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
        </a>
    @endauth
</div>
        </div>
    </header>

    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb-section">
        <div class="container-responsive">
            <div class="d-flex align-items-center">
                <a href="{{ route('home') }}" class="text-decoration-none me-3">
                    <i class="bi bi-house-door fs-4"></i>
                </a>
                <i class="bi bi-chevron-right me-3"></i>
                <span class="fs-5">Beranda</span>
                <i class="bi bi-chevron-right mx-3"></i>
                <a href="{{ route('profile.account') }}" class="text-decoration-none fs-5">Akun</a>
                <i class="bi bi-chevron-right mx-3"></i>
                <span class="fs-5 fw-bold">Pesanan</span>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            <!-- Left Sidebar - User Profile & Menu -->
            <div class="col-lg-4 mb-4">
                <div class="account-sidebar bg-white border rounded p-4">
                    <!-- User Profile Section -->
                    <div class="user-profile text-center mb-4">
                        <div class="profile-image mb-3">
                            <img src="https://via.placeholder.com/146x132/D9D9D9/000000?text=User" 
                                 alt="Profile Picture" 
                                 class="rounded-circle" 
                                 style="width: 146px; height: 132px; object-fit: cover;">
                        </div>
                        <div class="user-info">
                            <h5 class="mb-1">Hi, {{ auth()->user()->name }}</h5>
                            <p class="text-muted mb-0">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Account Menu -->
                    <div class="account-menu">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <a href="{{ route('profile.account') }}" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-person-circle me-3 fs-4"></i>
                                    <span class="fs-5">Akun</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="{{ route('orders.index') }}" class="d-flex align-items-center text-decoration-none text-dark">
                                    <i class="bi bi-bag-check me-3 fs-4"></i>
                                    <span class="fs-5">Pesanan</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="{{ route('favorites.index') }}" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-heart me-3 fs-4"></i>
                                    <span class="fs-5">Favorit</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="{{ route('reviews.index') }}" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-chat-dots me-3 fs-4"></i>
                                    <span class="fs-5">Review</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="#" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-geo-alt me-3 fs-4"></i>
                                    <span class="fs-5">Alamat</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="{{ route('profile.edit') }}" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-pencil-square me-3 fs-4"></i>
                                    <span class="fs-5">Edit Profil</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <a href="#" class="d-flex align-items-center text-decoration-none text-muted">
                                    <i class="bi bi-shield-lock me-3 fs-4"></i>
                                    <span class="fs-5">Kata Sandi</span>
                                </a>
                            </li>
                            <li class="mb-3">
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 d-flex align-items-center text-decoration-none text-muted">
                                        <i class="bi bi-box-arrow-right me-3 fs-4"></i>
                                        <span class="fs-5">Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Content - Orders -->
            <div class="col-lg-8">
                <div class="orders-content bg-white border rounded p-4">
                    <!-- Orders Header -->
                    <div class="orders-header mb-4">
                        <h4 class="mb-0">Pesanan</h4>
                    </div>

                    <!-- Order Status Tabs -->
                    <div class="order-tabs mb-4">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" data-status="all">Semua</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-status="pending">Belum dibayar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-status="shipped">Dikirim</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-status="completed">Selesai</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-status="cancelled">Dibatalkan</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Orders List -->
                    @if($orders->count() > 0)
                        <div class="orders-list">
                            <!-- Orders Table Header -->
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produk</th>
                                            <th>Tanggal</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($order->orderItems->first() && $order->orderItems->first()->product->image)
                                                            <img src="{{ asset('storage/' . $order->orderItems->first()->product->image) }}" 
                                                                 alt="{{ $order->orderItems->first()->product->name }}" 
                                                                 class="rounded me-3"
                                                                 style="width: 48px; height: 48px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                                 style="width: 48px; height: 48px;">
                                                                <i class="bi bi-image text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                @if($order->orderItems->first())
                                                                    {{ $order->orderItems->first()->product->name }}
                                                                @else
                                                                    Order #{{ $order->id }}
                                                                @endif
                                                            </div>
                                                            <small class="text-muted">
                                                                {{ $order->orderItems->count() }} item(s)
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small">{{ $order->created_at->format('d M Y') }}</div>
                                                    <div class="small text-muted">{{ $order->created_at->format('H:i') }}</div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                                </td>
                                                <td>
                                                    @if($order->status === 'completed')
                                                        <span class="badge bg-success">Selesai</span>
                                                    @elseif($order->status === 'pending')
                                                        <span class="badge bg-warning">Belum dibayar</span>
                                                    @elseif($order->status === 'processing')
                                                        <span class="badge bg-info">Diproses</span>
                                                    @elseif($order->status === 'shipped')
                                                        <span class="badge bg-primary">Dikirim</span>
                                                    @elseif($order->status === 'cancelled')
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                        Detail
                                                    </a>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($orders->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $orders->links() }}
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="empty-orders text-center py-5">
                            <i class="bi bi-bag-x display-1 text-muted mb-3"></i>
                            <h5 class="text-muted mb-3">Belum ada pesanan</h5>
                            
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="home-footer">
        <div class="container-responsive">
            <!-- Company Info -->
            <div class="footer-company-info">
                <h3>SandyWear</h3>
                <p>Jalan Mrangggen Sayung KM 04, Waru, Mranggen, Demak, Jawa Tengah.</p>
            </div>

            <!-- Products Menu -->
            <div class="footer-products">
                <h4>Produk</h4>
                <ul>
                    @foreach(\App\Models\Category::all() as $category)
                        <li><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-contact">
    <h4>Hubungi Kami</h4>
    <div class="social-icons" style="display:flex; gap:12px;">
        <a href="#" class="social-icon instagram-icon" aria-label="Instagram">
            <img src="{{ asset('icons/instagram.png') }}" alt="Instagram" style="width:32px; height:32px;">
        </a>
        <a href="#" class="social-icon whatsapp-icon" aria-label="WhatsApp">
            <img src="{{ asset('icons/wa.png') }}" alt="WhatsApp" style="width:32px; height:32px;">
        </a>
    </div>
</div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-line"></div>
                <p class="copyright">© Copyright SandyWear</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Order Status Filtering -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle status tab clicks
        document.querySelectorAll('.nav-link[data-status]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Update active tab
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                // Filter orders by status
                const status = this.getAttribute('data-status');
                filterOrdersByStatus(status);
            });
        });
        
        function filterOrdersByStatus(status) {
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const statusBadge = row.querySelector('.badge');
                    const orderStatus = getOrderStatusFromBadge(statusBadge);
                    
                    if (orderStatus === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }
        
        function getOrderStatusFromBadge(badge) {
            if (!badge) return '';
            
            const text = badge.textContent.trim();
            switch (text) {
                case 'Belum dibayar': return 'pending';
                case 'Dikirim': return 'shipped';
                case 'Selesai': return 'completed';
                case 'Dibatalkan': return 'cancelled';
                default: return '';
            }
        }
    });
    </script>
</body>
</html>
