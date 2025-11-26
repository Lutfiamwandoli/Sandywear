<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfirmasi Pemesanan - {{ config('app.name', 'SandyWear') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="order-confirmation-page">
    <!-- Header -->
    <header class="home-header">
        <div class="container-responsive">
            <div class="sandywear-logo">
                <a href="{{ route('home') }}">SandyWear</a>
            </div>
            <nav class="main-navigation">
                <a href="{{ route('home') }}" class="nav-item">Beranda</a>
                @php $categories = \App\Models\Category::all(); @endphp
                @foreach($categories->take(4) as $category)
                    <a href="{{ route('categories.show', $category) }}" class="nav-item">{{ $category->name }}</a>
                @endforeach
            </nav>
            <div class="search-container">
                <form class="search-form" method="GET" action="{{ route('products.index') }}">
                    <input type="text" name="search" placeholder="Cari" class="search-input" value="{{ request('search') }}">
                    <button type="submit" class="search-button">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
            </div>

            <div class="user-icons" style="display:flex; gap:16px;">
                @auth
                    <a href="{{ route('profile.edit') }}" class="icon-link account-icon" title="Profil">
                        <div style="width:40px; height:40px;"><img src="{{ asset('icons/Account.png') }}" alt="Profil" style="width:100%; height:100%; object-fit:contain;"></div>
                    </a>
                    <a href="{{ route('favorites.index') }}" class="icon-link favorite-icons" title="Favorit">
                        <div style="width:40px; height:40px;"><img src="{{ asset('icons/Favorite.png') }}" alt="Favorit" style="width:100%; height:100%; object-fit:contain;"></div>
                    </a>
                    <a href="{{ route('cart.index') }}" class="icon-link cart-icon" title="Keranjang">
                        <div style="width:40px; height:40px; position:relative;">
                            <img src="{{ asset('icons/Cart.png') }}" alt="Keranjang" style="width:100%; height:100%; object-fit:contain;">
                            @if(auth()->user()->cartItems->count() > 0)
                                <span style="position:absolute; top:-6px; right:-6px; background-color:#ff3b30; color:white; font-size:10px; font-weight:bold; padding:1px 4px; border-radius:50%; line-height:1;">
                                    {{ auth()->user()->cartItems->count() }}
                                </span>
                            @endif
                        </div>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="icon-link account-icon" title="Masuk">
                        <div style="width:40px; height:40px;"><img src="{{ asset('icons/Account.png') }}" alt="Masuk" style="width:100%; height:100%; object-fit:contain;"></div>
                    </a>
                    <a href="{{ route('login') }}" class="icon-link favorite-icon" title="Favorit">
                        <div style="width:40px; height:40px;"><img src="{{ asset('icons/Favorite.png') }}" alt="Favorit" style="width:100%; height:100%; object-fit:contain;"></div>
                    </a>
                    <a href="{{ route('login') }}" class="icon-link cart-icon" title="Keranjang">
                        <div style="width:40px; height:40px;"><img src="{{ asset('icons/Cart.png') }}" alt="Keranjang" style="width:100%; height:100%; object-fit:contain;"></div>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Breadcrumb Section -->
    <section class="confirmation-breadcrumb-section">
        <div class="confirmation-container-responsive">
            <i class="bi bi-house-door"></i>
            <span>Beranda</span>
        </div>
    </section>

    <!-- Main Content -->
    <main class="confirmation-main-content">
        <div class="confirmation-container-responsive">

            <!-- Header + Tombol Cetak -->
            <div class="confirmation-header flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Detail Pemesanan</h2>
                <a href="{{ route('orders.invoice.show', $order) }}" class="btn btn-success flex items-center">
    <i class="bi bi-printer me-2"></i>Lihat Invoice
</a>

            </div>

            <!-- Order Details Section -->
            <div class="confirmation-order-details">
                <div class="confirmation-table-header">
                    <div class="header-item">Produk</div>
                    <div class="header-item">Jumlah</div>
                    <div class="header-item">Harga</div>
                    <div class="header-item">Total</div>
                </div>

                @foreach($order->orderItems as $item)
                    <div class="confirmation-table-row">
                        <div class="row-item">{{ $item->product->name }}</div>
                        <div class="row-item">{{ $item->quantity }}</div>
                        <div class="row-item">{{ $item->formatted_price }}</div>
                        <div class="row-item">{{ $item->formatted_total_price }}</div>
                    </div>
                @endforeach

                <div class="confirmation-results-count">
                    {{ $order->orderItems->count() }} Results
                </div>
            </div>

            <!-- Confirmation Message -->
            <div class="confirmation-message mt-4">
                <div class="confirmation-message-text">
                    Silakan hubungi admin untuk proses konfirmasi pembayaran
                </div>
                <button class="confirmation-contact-button mt-2" onclick="contactAdmin()">
                    Hubungi Admin
                </button>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="confirmation-footer">
        <div class="confirmation-container-responsive">
            <div class="footer-company-info">
                <h3>SandyWear</h3>
                <p>Jalan Mrangggen Sayung KM 04, Waru, Mranggen, Demak, Jawa Tengah.</p>
            </div>

            <div class="footer-products">
                <h4>Produk</h4>
                <ul>
                    <li><a href="{{ route('categories.show', 'topi') }}">Topi</a></li>
                    <li><a href="{{ route('categories.show', 'sandal') }}">Sandal</a></li>
                    <li><a href="{{ route('categories.show', 'tas') }}">Tas</a></li>
                    <li><a href="{{ route('categories.show', 'dompet') }}">Dompet</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Hubungi Kami</h4>
                <div class="social-icons">
                    <div class="social-icon"><div class="icon-placeholder"></div></div>
                    <div class="social-icon"><div class="icon-placeholder"></div></div>
                </div>
            </div>

            <div class="footer-line"></div>
            <div class="copyright">© Copyright SandyWear</div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function contactAdmin() {
            const adminWhatsApp = '+6281234567890';
            const message = encodeURIComponent(`Halo Admin, saya ingin konfirmasi pembayaran untuk pesanan #{{ $order->order_number ?? 'ORD-001' }}`);
            const whatsappUrl = `https://wa.me/${adminWhatsApp}?text=${message}`;
            window.open(whatsappUrl, '_blank');
        }
    </script>
</body>
</html>
