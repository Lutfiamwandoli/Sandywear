<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Keranjang</title>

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
<body class="cart-page">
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
                @if(auth()->user()->cartItems->count() > 0)
                    <span style="position:absolute; top:-6px; right:-6px; background-color:#ff3b30; color:white; font-size:10px; font-weight:bold; padding:1px 4px; border-radius:50%; line-height:1;">
                        {{ auth()->user()->cartItems->count() }}
                    </span>
                @endif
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
    <div class="cart-breadcrumb-section">
        <div class="cart-container-responsive">
            <div class="d-flex align-items-center">
                <a href="{{ route('home') }}" class="text-decoration-none me-3">
                    <i class="bi bi-house-door fs-4"></i>
                </a>
                <i class="bi bi-chevron-left me-3"></i>
                <span class="fs-5">Beranda</span>
                <i class="bi bi-chevron-left mx-3"></i>
                <span class="fs-5 fw-bold">Keranjang</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="cart-main-content">
        @if($cartItems->count() > 0)
            <!-- Cart Items Container -->
            <div class="cart-items-container">
                <!-- Table Header -->
                <div class="cart-table-header">
                    <div class="checkbox-col">
                        <div class="cart-checkbox" onclick="toggleAllItems()"></div>
                    </div>
                    <div class="name-col">Nama</div>
                    <div class="quantity-col">Kuantitas</div>
                    <div class="price-col">Harga</div>
                    <div class="total-col">Total</div>
                </div>

                <!-- Cart Items -->
                @foreach($cartItems as $item)
                    <div class="cart-item-row" data-cart-id="{{ $item->id }}">
                        <div class="checkbox-col">
                            <div class="cart-checkbox" onclick="toggleItem({{ $item->id }})"></div>
                        </div>
                        
                        <div class="product-image">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                     alt="{{ $item->product->name }}" 
                                     style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px;">
                            @else
                                <div style="width: 48px; height: 48px; background: #ecf2ff; border-radius: 4px;"></div>
                            @endif
                        </div>
                        
                        <div class="product-name">{{ $item->product->name }}</div>
                        <div class="product-description">{{ $item->product->category->name }}</div>
                        
                        <div class="quantity-controls">
                            <div class="quantity-box">
                                <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}>-</button>
                                <input type="number" class="quantity-input" value="{{ $item->quantity }}" 
                                       min="1" max="{{ $item->product->stock }}"
                                       onchange="updateQuantity({{ $item->id }}, this.value)">
                                <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                        {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}>+</button>
                            </div>
                        </div>
                        
                        <div class="price-col">{{ $item->product->formatted_price }}</div>
                        <div class="total-col item-total">{{ $item->formatted_total_price }}</div>
                        
                        <button class="remove-btn" onclick="removeFromCart({{ $item->id }})">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <div class="summary-title">Total</div>
                
                <div class="summary-details">
                    Total Barang: {{ $cartItems->count() }}<br>
                    Total: Rp {{ number_format($total, 0, ',', '.') }}
                </div>
                
                <div class="summary-line"></div>
                
                <button class="checkout-btn" onclick="window.location.href='{{ route('checkout.index') }}'">
                    Checkout
                </button>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="empty-cart text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted mb-4"></i>
                <h3 class="mb-3">Keranjang Anda kosong</h3>
                <p class="text-muted mb-4">Sepertinya Anda belum menambahkan item ke keranjang.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-shop me-2"></i>Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="cart-footer">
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

        <!-- Social Icons -->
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
        <div class="footer-line"></div>
        <p class="copyright">© Copyright SandyWear</p>
    </footer>

    <!-- JavaScript for Cart Functionality -->
    <script>
    function updateQuantity(cartId, quantity) {
        if (quantity < 1) return;
        
        fetch(`/cart/${cartId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update item total
                document.querySelector(`[data-cart-id="${cartId}"] .item-total`).textContent = data.item_total;
                
                // Update cart summary
                updateCartSummary();
                
                // Update cart count in navigation
                updateCartCount(data.cart_count);
                
                // Update quantity input
                document.querySelector(`[data-cart-id="${cartId}"] .quantity-input`).value = quantity;
                
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Gagal memperbarui keranjang');
        });
    }

    function removeFromCart(cartId) {
        if (!confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) {
            return;
        }
        
        fetch(`/cart/${cartId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove item from DOM
                document.querySelector(`[data-cart-id="${cartId}"]`).remove();
                
                // Update cart summary
                updateCartSummary();
                
                // Update cart count
                updateCartCount(data.cart_count);
                
                // If cart is empty, reload page to show empty cart message
                if (data.cart_count === 0) {
                    location.reload();
                }
                
                showToast('success', data.message);
            } else {
                showToast('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Gagal menghapus item');
        });
    }

    function toggleItem(cartId) {
        // Toggle checkbox visual state
        const checkbox = document.querySelector(`[data-cart-id="${cartId}"] .cart-checkbox`);
        checkbox.classList.toggle('selected');
        updateCartSummary();
    }

    function toggleAllItems() {
        const allCheckboxes = document.querySelectorAll('.cart-item-row .cart-checkbox');
        const headerCheckbox = document.querySelector('.cart-table-header .cart-checkbox');
        const isSelected = headerCheckbox.classList.contains('selected');
        
        headerCheckbox.classList.toggle('selected');
        
        allCheckboxes.forEach(checkbox => {
            if (isSelected) {
                checkbox.classList.remove('selected');
            } else {
                checkbox.classList.add('selected');
            }
        });
        
        updateCartSummary();
    }

    function updateCartSummary() {
        const selectedItems = document.querySelectorAll('.cart-item-row .cart-checkbox.selected');
        let totalItems = selectedItems.length;
        let totalPrice = 0;
        
        selectedItems.forEach(checkbox => {
            const row = checkbox.closest('.cart-item-row');
            const totalText = row.querySelector('.total-col').textContent;
            const price = parseInt(totalText.replace(/[^\d]/g, ''));
            totalPrice += price;
        });
        
        document.querySelector('.summary-details').innerHTML = 
            `Total Barang: ${totalItems}<br>Total: Rp ${totalPrice.toLocaleString('id-ID')}`;
    }

    function updateCartCount(count) {
        const cartBadge = document.querySelector('.cart-count');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }

    function showToast(type, message) {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.zIndex = '9999';
        toast.textContent = message;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
    </script>
</body>
</html>
