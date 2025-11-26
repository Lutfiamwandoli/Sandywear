<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - {{ $category->name }}</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="category-page">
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
        <a href="#" class="icon-link favorite-icons" title="Favorit">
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
    

    <!-- Breadcrumb Section -->
 <section class="breadcrumb-section">
    <div class="container-responsive" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <div class="breadcrumb-container" style="display:flex; align-items:center; gap:8px;">
            
            <!-- Home Icon -->
            <div class="home-icon" style="width:24px; height:24px;">
                <img src="{{ asset('icons/Home.png') }}" alt="Home" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
            
            <!-- Breadcrumb Beranda -->
            <a href="{{ route('home') }}" class="breadcrumb-item" style="text-decoration:none; color:#1f2937; font-size:14px; font-weight:500;">Beranda</a>
            
            <!-- Separator / Back Icon (optional) -->
            <div class="back-icon" style="width:24px; height:24px;">
                <img src="{{ asset('icons/Back.png') }}" alt="Back" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
            
            <!-- Current Category -->
            <span class="breadcrumb-current" style="font-size:14px; color:#6b7280; font-weight:500;">{{ $category->name }}</span>
        </div>
    </div>
</section>


    <!-- Main Content -->
    <main class="category-main">
        <div class="container-responsive">
            <!-- Sidebar -->
            <aside class="category-sidebar">
    <h3 class="sidebar-title">Kategori Produk</h3>
    <ul class="category-list">
        @foreach(\App\Models\Category::all() as $cat)
            <li class="category-item {{ request()->route('category')?->id == $cat->id ? 'active' : '' }}">
                <a href="{{ route('categories.show', $cat) }}">{{ $cat->name }}</a>
            </li>
        @endforeach
    </ul>
</aside>


            <!-- Products Section -->
            <section class="products-section">
                <!-- Filter Bar -->
                <div class="filter-bar">
                    <div class="filter-left">
                        <span class="showing-items">Menampilkan Barang</span>
                        <div class="filter-line"></div>
                    </div>
                    <div class="filter-right">
                        <span class="filter-label">Filter:</span>
                        <select class="filter-select">
                            <option>Default</option>
                            <option>Harga Terendah</option>
                            <option>Harga Tertinggi</option>
                            <option>Terbaru</option>
                        </select>
                        <div class="filter-dropdown-icon">
                            <div class="icon-placeholder"></div>
                        </div>
                        
                        <span class="display-label">Tampilan: 15</span>
                        <div class="display-dropdown-icon">
                            <div class="icon-placeholder"></div>
                        </div>
                        
                        <div class="view-icons">
                            <div class="grid-view-icon active">
                                <div class="icon-placeholder"></div>
                            </div>
                            <div class="list-view-icon">
                                <div class="icon-placeholder"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="category-products-grid">
                    @foreach($products->take(6) as $index => $product)
                        <div class="category-product-item">
                            <a href="{{ route('products.show', $product) }}" class="product-link">
                                <div class="category-product-image" style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/268x430/D9D9D9/000000?text=' . urlencode($product->name) }}');">
                                    @if($product->stock <= 5 && $product->stock > 0)
                                        <span class="stock-badge low-stock">Stok Terbatas</span>
                                    @elseif($product->stock == 0)
                                        <span class="stock-badge out-of-stock">Habis</span>
                                    @endif
                                </div>
                                <div class="category-product-info">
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
                    @endforeach

                    @if($products->count() < 6)
                        @for($i = $products->count(); $i < 6; $i++)
                            <div class="category-product-item">
                                <div class="category-product-image placeholder-product">
                                    <div class="placeholder-text">Produk Segera Hadir</div>
                                </div>
                                <div class="category-product-info">
                                    <h3>Produk {{ $i + 1 }}</h3>
                                    <p>Rp 0</p>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="category-footer">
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
                    @foreach(\App\Models\Category::all() as $cat)
                        <li><a href="{{ route('categories.show', $cat) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

          <!-- Contact Info -->
<div class="footer-contact">
    <h4 style="font-size:16px; font-weight:bold; margin-bottom:8px;">Hubungi Kami</h4>
    <div class="social-icons" style="display:flex; gap:8px;">
        
        <!-- Instagram -->
        <a href="#" class="social-icon instagram-icon" aria-label="Instagram">
            <div style="width:32px; height:32px;">
                <img src="{{ asset('icons/Instagram.png') }}" alt="Instagram" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
        </a>

        <!-- WhatsApp -->
        <a href="#" class="social-icon whatsapp-icon" aria-label="WhatsApp">
            <div style="width:32px; height:32px;">
                <img src="{{ asset('icons/Whatsapp.png') }}" alt="WhatsApp" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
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
