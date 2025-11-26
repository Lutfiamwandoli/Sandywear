<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Beranda</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="home-page">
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

    <!-- Main Content -->
    <main class="home-main">
        <!-- Hero Banner -->
     <section class="hero-banner">
  <div class="hero-image">
    <img src="/images/baner.png" alt="Hero Banner" class="w-full h-full object-cover rounded-xl">
  </div>
</section>



        <!-- Featured Products Section -->
        <section class="featured-section">
            <div class="container-responsive">
                <h2 class="featured-title">Produk Unggulan</h2>
                <p class="featured-description">
                    Rangkul gaya Anda dengan pakaian chic ini, yang memadukan kenyamanan dan keanggunan. 
                    Wajib dimiliki untuk segala acara, sempurna untuk melengkapi lemari pakaian Anda.
                </p>

                <!-- Product Filter Tabs -->
                <div class="product-tabs">
                    <div class="tab-item active" onclick="showProducts('featured')">Produk Terlaris</div>
                    <div class="tab-item" onclick="showProducts('latest')">Produk Terbaru</div>
                </div>

                <!-- Product Grid -->
                <div class="product-grid" id="featured-products">
                @php
                    $featuredProducts = \App\Models\Product::with('category')->take(8)->get();
                @endphp

                @foreach($featuredProducts as $index => $product)
                    @if($index < 8)
                        <div class="product-item">
                            <a href="{{ route('products.show', $product) }}" class="product-link">
                                <div class="product-image" style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/268x430/D9D9D9/000000?text=' . urlencode($product->name) }}');">
                                    @if($product->stock <= 5 && $product->stock > 0)
                                        <span class="stock-badge low-stock">Stok Terbatas</span>
                                    @elseif($product->stock == 0)
                                        <span class="stock-badge out-of-stock">Habis</span>
                                    @endif
                                </div>
                                <div class="product-info">
                                    <h3>{{ $product->name }}</h3>
                                    <p>{{ $product->formatted_price }}</p>
                                    @if($product->isInStock())
                                        <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }}, event)">
                                            Tambah ke Keranjang
                                        </button>
                                    @else
                                        <button class="add-to-cart-btn disabled" disabled>
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endif
                @endforeach

                @if($featuredProducts->count() < 8)
                    @for($i = $featuredProducts->count(); $i < 8; $i++)
                        <div class="product-item">
                            <div class="product-image placeholder-product">
                                <div class="placeholder-text">Produk Segera Hadir</div>
                            </div>
                            <div class="product-info">
                                <h3>Produk {{ $i + 1 }}</h3>
                                <p>Rp 0</p>
                            </div>
                        </div>
                    @endfor
                @endif
            </div>

            <!-- Latest Products Grid (Hidden by default) -->
            <div class="product-grid" id="latest-products" style="display: none;">
                @php
                    $latestProducts = \App\Models\Product::with('category')->latest()->take(8)->get();
                @endphp

                @foreach($latestProducts as $index => $product)
                    @if($index < 8)
                        <div class="product-item">
                            <a href="{{ route('products.show', $product) }}" class="product-link">
                                <div class="product-image" style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/268x430/D9D9D9/000000?text=' . urlencode($product->name) }}');">
                                    @if($product->stock <= 5 && $product->stock > 0)
                                        <span class="stock-badge low-stock">Stok Terbatas</span>
                                    @elseif($product->stock == 0)
                                        <span class="stock-badge out-of-stock">Habis</span>
                                    @endif
                                </div>
                                <div class="product-info">
                                    <h3>{{ $product->name }}</h3>
                                    <p>{{ $product->formatted_price }}</p>
                                    @if($product->isInStock())
                                        <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }}, event)">
                                            Tambah ke Keranjang
                                        </button>
                                    @else
                                        <button class="add-to-cart-btn disabled" disabled>
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endif
                @endforeach

                @if($latestProducts->count() < 8)
                    @for($i = $latestProducts->count(); $i < 8; $i++)
                        <div class="product-item">
                            <div class="product-image placeholder-product">
                                <div class="placeholder-text">Produk Segera Hadir</div>
                            </div>
                            <div class="product-info">
                                <h3>Produk {{ $i + 1 }}</h3>
                                <p>Rp 0</p>
                            </div>
                        </div>
                    @endfor
                @endif
                </div>
            </div>
        </section>
    </main>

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

    <!-- JavaScript for functionality -->
    <script>
        // Product tab switching
        function showProducts(type) {
            const featuredGrid = document.getElementById('featured-products');
            const latestGrid = document.getElementById('latest-products');
            const tabs = document.querySelectorAll('.tab-item');
            
            // Remove active class from all tabs
            tabs.forEach(tab => tab.classList.remove('active'));
            
            if (type === 'featured') {
                featuredGrid.style.display = 'block';
                latestGrid.style.display = 'none';
                tabs[0].classList.add('active');
            } else {
                featuredGrid.style.display = 'none';
                latestGrid.style.display = 'block';
                tabs[1].classList.add('active');
            }
        }

        // Add to cart functionality
        function addToCart(productId, event) {
            event.preventDefault();
            event.stopPropagation();
            
            @auth
                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Produk berhasil ditambahkan ke keranjang!');
                        // Update cart count if exists
                        const cartCount = document.querySelector('.cart-count');
                        if (cartCount) {
                            cartCount.textContent = data.cart_count;
                        } else if (data.cart_count > 0) {
                            // Create cart count element if it doesn't exist
                            const cartIcon = document.querySelector('.cart-icon .icon-placeholder');
                            const countSpan = document.createElement('span');
                            countSpan.className = 'cart-count';
                            countSpan.textContent = data.cart_count;
                            cartIcon.appendChild(countSpan);
                        }
                    } else {
                        alert('Gagal menambahkan produk ke keranjang: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menambahkan produk ke keranjang');
                });
            @else
                alert('Silakan login terlebih dahulu untuk menambahkan produk ke keranjang');
                window.location.href = '{{ route("login") }}';
            @endauth
        }

        // Search functionality
        document.querySelector('.search-form').addEventListener('submit', function(e) {
            const searchInput = document.querySelector('.search-input');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                alert('Masukkan kata kunci pencarian');
            }
        });
    </script>
</body>
</html>
