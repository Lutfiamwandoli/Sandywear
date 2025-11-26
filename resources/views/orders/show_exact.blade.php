<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - SandyWear</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="order-detail-page">
        <!-- SandyWear Logo -->
        <div class="order-detail-sandywear-logo">
            <a href="{{ route('home') }}">SandyWear</a>
        </div>

        <!-- Navigation Group -->
        <div class="order-detail-nav-group">
            <a href="{{ route('home') }}" class="order-detail-nav-beranda">Beranda</a>
            <a href="{{ route('categories.show', 1) }}" class="order-detail-nav-topi">Topi</a>
            <a href="{{ route('categories.show', 2) }}" class="order-detail-nav-sandal">Sandal</a>
            <a href="{{ route('categories.show', 3) }}" class="order-detail-nav-tas">Tas</a>
            <a href="{{ route('categories.show', 4) }}" class="order-detail-nav-dompet">Dompet</a>
        </div>

        <!-- Search Rectangle -->
        <div class="order-detail-search-rectangle">
            <div class="order-detail-search-text">Cari</div>
            <div class="order-detail-search-icon">
                <div class="vector"></div>
            </div>
        </div>

        <!-- User Icons -->
        <a href="{{ route('profile.edit') }}">
            <div class="order-detail-account-icon"></div>
        </a>
        <a href="{{ route('orders.index') }}">
            <div class="order-detail-favorite-icon"></div>
        </a>
        <a href="{{ route('cart.index') }}">
            <div class="order-detail-cart-icon"></div>
        </a>

        <!-- Breadcrumb Rectangle -->
        <div class="order-detail-breadcrumb-rectangle">
            <div class="order-detail-home-icon"></div>
            <div class="order-detail-back-icon"></div>
            <div class="order-detail-breadcrumb-beranda">Beranda</div>
            <div class="order-detail-breadcrumb-pesanan">Pesanan</div>
        </div>

        <!-- Sidebar Rectangle -->
        <div class="order-detail-sidebar-rectangle">
            <!-- User Avatar -->
            <div class="order-detail-user-avatar"></div>
            
            <!-- User Info -->
            <div class="order-detail-user-info">
                Hi, {{ auth()->user()->name }}<br>
                {{ auth()->user()->email }}
            </div>
            
            <!-- User Divider -->
            <div class="order-detail-user-divider"></div>
            
            <!-- Sidebar Menu -->
            <div class="order-detail-sidebar-menu">
                Akun<br>
                Pesanan<br>
                Favorit<br>
                Review<br>
                Alamat<br>
                Edit Profil<br>
                Kata Sandi<br>
                Logout
            </div>
            
            <!-- Menu Icons -->
            <div class="order-detail-menu-icon-user"></div>
            <div class="order-detail-menu-icon-pass"></div>
            <div class="order-detail-menu-icon-favorite"></div>
            <div class="order-detail-menu-icon-chat"></div>
            <div class="order-detail-menu-icon-location"></div>
            <div class="order-detail-menu-icon-pen"></div>
            <div class="order-detail-menu-icon-lock"></div>
            <div class="order-detail-menu-icon-logout"></div>
        </div>

        <!-- Content Rectangle -->
        <div class="order-detail-content-rectangle">
            <!-- Order Details Title -->
            <div class="order-detail-title">Order Details</div>
            
            <!-- Order Summary Header -->
            <div class="order-detail-summary-header">
                <div class="order-detail-order-number-header">Order Number</div>
                <div class="order-detail-date-header">Date</div>
                <div class="order-detail-total-header">Total</div>
                <div class="order-detail-status-header">Status</div>
            </div>
            
            <!-- Order Data -->
            <div class="order-detail-order-number">{{ $order->order_number }}</div>
            <div class="order-detail-date">{{ $order->created_at->format('Y-m-d') }}</div>
            <div class="order-detail-total">${{ number_format($order->total_amount, 2) }}</div>
            <div class="order-detail-status">
                @if($order->status === 'pending')
                    Unpaid
                @else
                    {{ ucfirst($order->status) }}
                @endif
            </div>
            
            <!-- Product Table Headers -->
            <div class="order-detail-product-header"></div>
            <div class="order-detail-product-label">Product</div>
            <div class="order-detail-price-label">Price</div>
            <div class="order-detail-quantity-label">Quantity</div>
            <div class="order-detail-subtotal-label">Subtotal</div>
            
            <!-- Product Items -->
            @foreach($order->orderItems as $index => $item)
                @if($index == 0)
                    <div class="order-detail-product-image-1"></div>
                    <div class="order-detail-product-name-1">{{ $item->product->name }}</div>
                    <div class="order-detail-product-sku-1">{{ $item->product->sku ?? 'N/A' }}</div>
                    <div class="order-detail-product-price-1">${{ number_format($item->price, 2) }}</div>
                    <div class="order-detail-product-quantity-1">{{ $item->quantity }}</div>
                    <div class="order-detail-product-subtotal-1">${{ number_format($item->price * $item->quantity, 2) }}</div>
                    
                    @if($order->status === 'pending')
                        <div class="order-detail-cancel-button-1">
                            <div class="order-detail-cancel-text-1">Cancel</div>
                        </div>
                    @endif
                @elseif($index == 1)
                    <div class="order-detail-product-image-2"></div>
                    <div class="order-detail-product-name-2">{{ $item->product->name }}</div>
                    <div class="order-detail-product-sku-2">{{ $item->product->sku ?? 'N/A' }}</div>
                @endif
            @endforeach
            
            <!-- Total Section -->
            <div class="order-detail-total-label">Total</div>
            <div class="order-detail-total-amount">${{ number_format($order->total_amount, 2) }}</div>
        </div>

        <!-- Footer Rectangle -->
        <div class="order-detail-footer-rectangle">
            <!-- Footer Company -->
            <div class="order-detail-footer-company">
                SandyWear<br>
                Jalan Mrangggen Sayung KM 04, Waru, Mranggen, Demak, Jawa Tengah.
            </div>
            
            <!-- Footer Products -->
            <div class="order-detail-footer-products">
                Produk<br>
                Topi<br>
                Sandal<br>
                Tas<br>
                Dompet
            </div>
            
            <!-- Footer Contact -->
            <div class="order-detail-footer-contact">Hubungi Kami</div>
            
            <!-- Social Icons Frame -->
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
            
            <!-- Footer Line -->
            <div class="order-detail-footer-line"></div>
            
            <!-- Copyright -->
            <div class="order-detail-copyright">© Copyright SandyWear</div>
        </div>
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
