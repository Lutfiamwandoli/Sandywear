<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Detail Pesanan</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/css/components/order-detail.css', 'resources/js/app.js'])
</head>
<body class="order-detail-page">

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
                <a href="{{ route('home') }}" class="text-decoration-none text-muted fs-5">Beranda</a>
                <i class="bi bi-chevron-right mx-3"></i>
                <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted fs-5">Pesanan</a>
                <i class="bi bi-chevron-right mx-3"></i>
                <span class="fs-5 fw-bold">Detail Pesanan</span>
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
                                <a href="{{ route('addresses.index') }}" class="d-flex align-items-center text-decoration-none text-muted">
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
                                <a href="{{ route('profile.password') }}" class="d-flex align-items-center text-decoration-none text-muted">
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

            <!-- Right Content - Order Details -->
            <div class="col-lg-8">
                <div class="order-detail-content">

                    <h4 class="mb-4">Detail Pesanan</h4>

                    <!-- Order Summary -->
                    <div class="order-summary-box mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Nomor Pesanan</strong>
                                <div>{{ $order->order_number }}</div>
                            </div>
                            <div class="col-md-3">
                                <strong>Tanggal</strong>
                                <div>{{ $order->created_at->format('d M Y') }}</div>
                            </div>
                            <div class="col-md-3">
                                <strong>Total</strong>
                                <div>Rp {{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', '.') }}</div>
                            </div>
                            <div class="col-md-3">
                                <strong>Status</strong>
                                <div>{{ ucfirst($order->status) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="product-details-box mb-4">
                        <h5 class="mb-3">Produk</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Kuantitas</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ optional($item->product)->image ?? '/images/default-product.jpg' }}" alt="{{ optional($item->product)->name ?? '-' }}" style="width: 50px; height: 50px; object-fit: cover; margin-right: 15px;">
                                            <div>
                                                <div>{{ optional($item->product)->name ?? '-' }}</div>
                                                <div class="text-muted small">SKU: {{ optional($item->product)->sku ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity ?? 0 }}</td>
                                    <td>Rp {{ number_format(($item->price ?? 0) * ($item->quantity ?? 0), 0, ',', '.') }}</td>
                                    <td>
                                        @if($order->status === 'pending')
                                            <button class="btn btn-sm btn-danger" onclick="cancelOrderItem({{ $item->id }})">Batalkan</button>
                                        @elseif($order->status === 'completed')
                                            @php
                                                $hasReviewed = auth()->user()->reviews()->where('product_id', $item->product_id)->exists();
                                            @endphp
                                            @if($hasReviewed)
                                                <button class="btn btn-sm btn-success" disabled>Diulas</button>
                                            @else
                                                <a href="{{ route('reviews.create', ['product' => $item->product_id]) }}" class="btn btn-sm btn-primary">Ulas</a>
                                            @endif
                                        @endif
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Shipping Information -->
                    <div class="shipping-info-box mb-4">
                        <h5 class="mb-3">Informasi Pengiriman</h5>
                        <b>{{ auth()->user()->name }}</b><br>
                        {{ auth()->user()->phone ?? 'Nomor telepon tidak tersedia' }}<br>
                        {{ $order->shipping_address ?? 'Alamat tidak tersedia' }}
                    </div>

                    <!-- Order History -->
                    <div class="order-history-box">
                        <h5 class="mb-3">Riwayat Pesanan</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Waktuuu</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                    <td>{{ ucfirst($order->status) }}</td>
                                    <td>Pesanan dibuat.</td>
                                </tr>
                                @if($order->status == 'cancelled')
                                <tr>
                                    <td>{{ $order->updated_at->format('d M Y, H:i') }}</td>
                                    <td>{{ ucfirst($order->status) }}</td>
                                    <td>Pesanan dibatalkan.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('reviews.create')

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

    <!-- JavaScript -->
    <script>
        // Cancel order item function
        function cancelOrderItem(itemId) {
            if (confirm('Apakah Anda yakin ingin membatalkan item ini?')) {
                // Add AJAX call to cancel item
                fetch(`/order-items/${itemId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Item berhasil dibatalkan.');
                        location.reload();
                    } else {
                        alert('Gagal membatalkan item: ' + (data.message || 'Silakan coba lagi.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan.');
                });
            }
        }
    </script>

</body>
</html>
