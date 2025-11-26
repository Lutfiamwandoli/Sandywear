<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail - SandyWear</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="order-detail-page">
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

        <!-- Breadcrumb -->
        <div class="order-detail-breadcrumb">
            <span>🏠</span>
            <span>←</span>
            <span><a href="{{ route('home') }}">Beranda</a></span>
            <span>Pesanan</span>
        </div>

        <!-- Main Content -->
        <div class="order-detail-main">
            <!-- Sidebar -->
            <aside class="order-detail-sidebar">
                <div class="order-detail-user-profile">
                    <div class="order-detail-avatar"></div>
                    <div class="order-detail-user-info">
                        <h3>Hi, {{ auth()->user()->name }}</h3>
                        <p>{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <div class="order-detail-divider"></div>
                
                <ul class="order-detail-menu">
                    <li>
                        <a href="{{ route('profile.account') }}">
                            <div class="order-detail-menu-icon"></div>
                            Akun
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('orders.index') }}" class="active">
                            <div class="order-detail-menu-icon"></div>
                            Pesanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.favorites') }}">
                            <div class="order-detail-menu-icon"></div>
                            Favorit
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.reviews') }}">
                            <div class="order-detail-menu-icon"></div>
                            Review
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('addresses.index') }}">
                            <div class="order-detail-menu-icon"></div>
                            Alamat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}">
                            <div class="order-detail-menu-icon"></div>
                            Edit Profil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.password') }}">
                            <div class="order-detail-menu-icon"></div>
                            Kata Sandi
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="#" onclick="this.closest('form').submit();">
                                <div class="order-detail-menu-icon"></div>
                                Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </aside>

            <!-- Content -->
            <main class="order-detail-content">
                <h1 class="order-detail-title">Detail Pesanan</h1>

                <!-- Order Summary -->
                <div class="order-detail-summary">
                    <div class="order-detail-summary-grid">
                        <div class="order-detail-summary-item">
                            <h4>{{ $order->orderItems->count() }}</h4>
                            <p>Pesanan</p>
                        </div>
                        <div class="order-detail-summary-item">
                            <h4>{{ $order->orderItems->where('status', '!=', 'cancelled')->count() }}</h4>
                            <p>Favorit</p>
                        </div>
                        <div class="order-detail-summary-item">
                            <h4>1</h4>
                            <p>Alamat</p>
                        </div>
                        <div class="order-detail-summary-item">
                            <h4>→</h4>
                            <p>Edit Profile</p>
                        </div>
                    </div>
                </div>

                <!-- Order Information -->
                <div class="order-detail-info">
                    <h3>Informasi Pesanan</h3>
                    <div class="order-detail-info-grid">
                        <div class="order-detail-info-item">
                            <span class="order-detail-info-label">Nomor Pesanan:</span>
                            <span class="order-detail-info-value">{{ $order->order_number }}</span>
                        </div>
                        <div class="order-detail-info-item">
                            <span class="order-detail-info-label">Tanggal Pesanan:</span>
                            <span class="order-detail-info-value">{{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="order-detail-info-item">
                            <span class="order-detail-info-label">Total Pembayaran:</span>
                            <span class="order-detail-info-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="order-detail-info-item">
                            <span class="order-detail-info-label">Status:</span>
                            <span class="order-detail-info-value">
                                @if($order->status === 'pending')
                                    <span style="color: #F41A5F;">Menunggu Pembayaran</span>
                                @elseif($order->status === 'processing')
                                    <span style="color: #FFA500;">Diproses</span>
                                @elseif($order->status === 'shipped')
                                    <span style="color: #007BFF;">Dikirim</span>
                                @elseif($order->status === 'delivered')
                                    <span style="color: #28A745;">Selesai</span>
                                @else
                                    <span style="color: #6C757D;">{{ ucfirst($order->status) }}</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="order-detail-products">
                    <h3>Produk yang Dipesan</h3>
                    <table class="order-detail-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div class="order-detail-product-img"></div>
                                        <div>
                                            <div class="order-detail-product-name">{{ $item->product->name }}</div>
                                            <div class="order-detail-product-sku">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status === 'pending')
                                        <button class="order-detail-cancel-btn" onclick="cancelItem({{ $item->id }})">
                                            Batal
                                        </button>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Shipping Information -->
                <div class="order-detail-shipping">
                    <h3>Informasi Pengiriman</h3>
                    <div class="order-detail-shipping-grid">
                        <div class="order-detail-address">
                            <h4>Alamat Pengirim</h4>
                            <p>
                                SandyWear<br>
                                Jalan Mrangggen Sayung KM 04<br>
                                Waru, Mranggen, Demak<br>
                                Jawa Tengah, Indonesia<br>
                                Kode Pos: 59567
                            </p>
                        </div>
                        <div class="order-detail-address">
                            <h4>Alamat Penerima</h4>
                            <p>
                                {{ auth()->user()->name }}<br>
                                {{ $order->shipping_address ?? auth()->user()->address ?? 'Alamat belum diisi' }}<br>
                                Indonesia
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Order History -->
                <div class="order-detail-history">
                    <h3>Riwayat Pesanan</h3>
                    <table class="order-detail-history-table">
                        <thead>
                            <tr>
                                <th>Kode Express</th>
                                <th>Nomor</th>
                                <th>Perusahaan</th>
                                <th>Waktu</th>
                                <th>Info Pengiriman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>EXP001</td>
                                <td>{{ $order->order_number }}</td>
                                <td>JNE Express</td>
                                <td>{{ $order->created_at->format('H:i') }}</td>
                                <td>
                                    @if($order->status === 'pending')
                                        <span style="color: #8D8D8C;">unpaid</span>
                                    @else
                                        Pesanan diproses
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>

        <!-- Footer -->
        <footer class="order-detail-footer">
            <div class="order-detail-footer-content">
                <div>
                    <h4>SandyWear</h4>
                    <p>Jalan Mrangggen Sayung KM 04, Waru, Mranggen, Demak, Jawa Tengah.</p>
                </div>
                <div>
                    <h4>Produk</h4>
                    <ul>
                        <li>Topi</li>
                        <li>Sandal</li>
                        <li>Tas</li>
                        <li>Dompet</li>
                    </ul>
                </div>
                <div>
                    <h4>Hubungi Kami</h4>
                    <div class="order-detail-social">
                        <div class="order-detail-social-icon"></div>
                        <div class="order-detail-social-icon"></div>
                    </div>
                </div>
            </div>
            <div class="order-detail-footer-line"></div>
            <div class="order-detail-copyright">
                © Copyright SandyWear
            </div>
        </footer>
    </div>

    <script>
        function cancelItem(itemId) {
            if (confirm('Apakah Anda yakin ingin membatalkan item ini?')) {
                // AJAX call to cancel item
                fetch(`/orders/items/${itemId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal membatalkan item');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
    </script>
</body>
</html>
