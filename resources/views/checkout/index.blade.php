<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - {{ config('app.name', 'SandyWear') }}</title>
    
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
<body class="checkout-page">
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
    
    <!-- Breadcrumb Section -->
    <section class="checkout-breadcrumb-section">
        <div class="checkout-container-responsive">
            <i class="bi bi-house-door"></i>
            <i class="bi bi-chevron-left"></i>
            <span>Beranda</span>
            <span>Checkout</span>
        </div>
    </section>
    
    <!-- Main Content -->
    <main class="checkout-main-content">
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            
            <!-- Left Column - Checkout Form -->
            <div class="checkout-form-container">
               <!-- Alamat Pengiriman -->
<div style="margin-bottom: 20px;">
    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Alamat Pengiriman</h3>

    @forelse($addresses as $address)
        <label for="address-{{ $address->id }}" 
               style="display: flex; align-items: flex-start; padding: 12px; border: 1px solid #ccc; 
                      border-radius: 8px; margin-bottom: 10px; cursor: pointer;">
            
            <input type="radio" name="shipping_address_id"
                   value="{{ $address->id }}"
                   id="address-{{ $address->id }}"
                   style="margin-top: 4px; margin-right: 10px;"
                   @checked($address->is_default)>
            
            <div>
                <div style="font-weight: bold; margin-bottom: 2px;">{{ $address->name }}</div>
                <div style="margin-bottom: 2px;"> {{ $address->phone }}</div>
                <div style="margin-bottom: 2px;">{{ $address->address_line_1 }} {{ $address->address_line_2 }}</div>
                <div style="font-size: 13px; color: #666;">
                    {{ $address->city }}, {{ $address->state }}, {{ $address->country }} ({{ $address->postal_code }})
                </div>
            </div>
        </label>
    @empty
        <p style="color: red;">Belum ada alamat. 
            <a href="{{ route('addresses.create') }}" style="color: blue; text-decoration: underline;">
                Tambah alamat sekarang
            </a>
        </p>
    @endforelse

    <a href="{{ route('addresses.create') }}" 
       style="display: inline-block; margin-top: 8px; color: blue; font-weight: bold; text-decoration: none;">
       + Tambah Alamat
    </a>
</div>

                
               <!-- Metode Pengiriman -->
<div style="margin-bottom: 20px;">
    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Metode Pengiriman</h3>

    @php
        $shippingMethods = [
            'jne' => 'JNE Express',
            'jnt' => 'J&T Express',
            'sicepat' => 'SiCepat',
            'pos' => 'POS Indonesia'
        ];
    @endphp

    @foreach($shippingMethods as $key => $label)
        <label for="shipping_{{ $key }}" 
               style="display: flex; align-items: center; padding: 10px; border: 1px solid #ccc;
                      border-radius: 6px; margin-bottom: 8px; cursor: pointer;">
            <input type="radio" name="shipping_method" id="shipping_{{ $key }}" value="{{ $key }}" 
                   style="margin-right: 10px;" @checked($loop->first)>
            <span>{{ $label }}</span>
        </label>
    @endforeach
</div>


<!-- Metode Pembayaran -->
<div style="margin-bottom: 20px;">
    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Metode Pembayaran</h3>

    @php
        $paymentMethods = [
            'admin' => 'Bayar ke Admin',
            'bank_transfer' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet (OVO, Dana, Gopay)'
        ];
    @endphp

    @foreach($paymentMethods as $key => $label)
        <label for="payment_{{ $key }}" 
               style="display: flex; align-items: center; padding: 10px; border: 1px solid #ccc;
                      border-radius: 6px; margin-bottom: 8px; cursor: pointer;">
            <input type="radio" name="payment_method" id="payment_{{ $key }}" value="{{ $key }}" 
                   style="margin-right: 10px;" @checked($loop->first)>
            <span>{{ $label }}</span>
        </label>
    @endforeach
</div>

                
                <!-- Catatan -->
                <div class="checkout-notes-section">
                    <h3 class="checkout-section-title">Catatan</h3>
                    <textarea class="checkout-notes-textarea" name="notes" placeholder="Catatan">{{ old('notes') }}</textarea>
                </div>
            </div>
            
            <!-- Right Column - Order Summary -->
            <div class="checkout-order-summary">
                <h2 class="checkout-order-title">Pesanan</h2>
                
                <!-- Order Items -->
                <div class="checkout-order-items">
                    <!-- Header -->
                    <div class="checkout-items-header">
                        <div class="name-col">Name</div>
                        <div class="quantity-col">Quantity</div>
                    </div>
                    
                    <!-- Items -->
                    @foreach($cartItems as $item)
                    <div class="checkout-item-row">
                        <div class="checkout-item-image">
    <img src="{{ asset('storage/' . $item->product->image) }}" 
         alt="{{ $item->product->name }}" 
         style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
</div>

                        <div class="checkout-item-info">
                            <div class="checkout-item-name">{{ $item->product->name }}</div>
                            <div class="checkout-item-description">{{ $item->product->description ?? 'Product description' }}</div>
                        </div>
                        <div class="checkout-item-quantity">{{ $item->quantity }}</div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Order Total -->
                <div class="checkout-order-total">
                    <div class="checkout-total-text">
                        Total Barang {{ $cartItems->sum('quantity') }}<br>
                        Total Rp {{ number_format($grandTotal, 0, '.', '.') }}
                    </div>
                </div>
                
                <!-- Checkout Button -->
                <button type="submit" class="checkout-submit-btn">
                    Checkout
                </button>
            </div>
        </form>
    </main>
    
    <!-- Footer -->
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
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (!paymentMethod) {
                e.preventDefault();
                alert('Please select a payment method');
                return;
            }
            
            // Show loading state
            const submitBtn = document.querySelector('.checkout-submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Processing...';
        });
        
        // Interactive elements
        document.querySelectorAll('.checkout-address-select, .checkout-shipping-select, .checkout-payment-select').forEach(function(element) {
            element.addEventListener('click', function() {
                // Remove active class from all selects
                document.querySelectorAll('.checkout-address-select, .checkout-shipping-select, .checkout-payment-select').forEach(function(el) {
                    el.style.background = '#d9d9d9';
                });
                
                // Add active class to clicked element
                this.style.background = '#1e5eff';
            });
        });
        
        // Checkbox functionality
        document.querySelector('.checkout-checkbox').addEventListener('click', function() {
            if (this.style.background === 'rgb(30, 94, 255)') {
                this.style.background = '#d9d9d9';
            } else {
                this.style.background = '#1e5eff';
            }
        });
        
        // Auto-select first payment method
        document.addEventListener('DOMContentLoaded', function() {
            const firstPaymentSelect = document.querySelector('.checkout-payment-select');
            if (firstPaymentSelect) {
                firstPaymentSelect.style.background = '#1e5eff';
            }
        });
    </script>
</body>
</html>
