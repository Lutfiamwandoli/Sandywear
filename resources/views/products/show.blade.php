<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - {{ $product->name }}</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="product-detail-page">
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
            <span class="breadcrumb-current" style="font-size:14px; color:#6b7280; font-weight:500;">{{ $product->name }}</span>
        </div>
    </div>
</section>



    <!-- Main Content -->
    <main class="product-detail-main">
        <div class="product-detail-container">
            <div class="product-detail-grid">
                <!-- Product Images Section -->
                <div class="product-image-section">
                    <!-- Thumbnail Image -->
                    <div class="product-thumbnail" style="width: 182px; height: 250px; background: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/182x250/D9D9D9/000000?text=' . urlencode($product->name) }}'), #D9D9D9; background-size: cover; background-position: center; border-radius: 20px; margin-bottom: 2rem;"></div>
                    
                    <!-- Main Product Image -->
                    <div class="product-main-image" style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/475x837/D9D9D9/000000?text=' . urlencode($product->name) }}');"></div>
                </div>

                <!-- Product Info Section -->
                <div class="product-info-section">
                    <!-- Product Title and Price -->
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <div class="product-price">{{ $product->formatted_price }}</div>

                    <!-- Availability Status -->
                    <div class="product-availability {{ $product->isInStock() ? 'available' : 'unavailable' }}">
                        {{ $product->isInStock() ? 'Tersedia' : 'Habis' }}
                    </div>

                    <!-- Product Meta Information -->
                    <div class="product-meta">
                        <div class="product-meta-item">Kode Barang : {{ $product->sku ?? 'N/A' }}</div>
                        <div class="product-meta-item">Kategori : {{ $product->category->name }}</div>
                    </div>

                    <!-- Color Options -->
                    @if($product->variants->count() > 0)
                        <div class="product-colors">
                            <h4>Warna</h4>
                            <div class="color-options">
                                @foreach($product->variants->unique('color') as $variant)
                                    @if($variant->color)
                                        <div class="color-option" data-color="{{ $variant->color }}">
                                            {{ $variant->color }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="product-colors">
                            <h4>Warna</h4>
                            <div class="color-options">
                                <div class="color-option selected">Biru</div>
                                <div class="color-option">Hitam</div>
                                <div class="color-option">Putih</div>
                            </div>
                        </div>
                    @endif

                    <!-- Product Actions -->
                    @if($product->isInStock())
                        <div class="product-actions">
                            <!-- Quantity Selector -->
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                            </div>

                            <!-- Add to Cart Button -->
                            <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }})">
                                Tambah ke Keranjang
                            </button>

                            <!-- Buy Now Button -->
                            <button class="buy-now-btn" onclick="buyNow({{ $product->id }})">
    Beli Sekarang
</button>
                        </div>
                    @else
                        <div class="product-actions">
                            <button class="add-to-cart-btn" disabled style="background: #ccc; cursor: not-allowed;">
                                Stok Habis
                            </button>
                        </div>
                    @endif

                    <!-- Add to Favorites -->
                  <div class="favorite-section" onclick="toggleFavorite({{ $product->id }})" style="cursor:pointer; display:flex; align-items:center;">
    <img id="favorite-icon-{{ $product->id }}" 
         src="{{ auth()->user() && auth()->user()->favoriteProducts->contains($product->id) ? asset('icons/Favorite.png') : asset('icons/Favorite.png') }}" 
         alt="Heart Icon"
         style="width:28px; height:28px; margin-right:8px; transition: transform 0.3s ease;">
    <span class="favorite-text" id="favorite-text-{{ $product->id }}">
        {{ auth()->user() && auth()->user()->favoriteProducts->contains($product->id) ? 'Favorit' : 'Tambah ke Favorit' }}
    </span>
</div>

                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs">
                <div class="tab-navigation">
                    <div class="tab-item active" onclick="showTab('description')">Deskripsi</div>
                    <div class="tab-item" onclick="showTab('review')">Review</div>
                </div>

                <div class="tab-content">
                    <div class="tab-pane active" id="description-pane">
                        <p>{{ $product->description ?: 'SandyWear adalah platform e-commerce inovatif berbasis Laravel 11 yang berbasis sumber terbuka dan mendukung multibahasa serta multimata uang.' }}</p>
                    </div>
                    <div class="tab-pane" id="review-pane">
    @if($product->reviews->count() > 0)
        @foreach($product->reviews as $review)
            <div style="border-bottom:1px solid #e5e7eb; padding:12px 0;">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <strong>{{ $review->user->name ?? 'User' }}</strong>
                    <span style="font-size:14px; color:#6b7280;">
                        {{ $review->created_at->format('d M Y') }}
                    </span>
                </div>

                <div style="margin:6px 0;">
                    @for($i=1; $i<=5; $i++)
                        @if($i <= $review->rating)
                            <span style="color:#f59e0b;">★</span>
                        @else
                            <span style="color:#d1d5db;">★</span>
                        @endif
                    @endfor
                </div>

                <p style="margin:0; color:#374151;">{{ $review->comment }}</p>
            </div>
        @endforeach
    @else
        <p>Belum ada review untuk produk ini.</p>
    @endif
</div>

                </div>
            </div>
        </div>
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
        // Quantity controls
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const maxValue = parseInt(quantityInput.max);
            
            if (currentValue < maxValue) {
                quantityInput.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const minValue = parseInt(quantityInput.min);
            
            if (currentValue > minValue) {
                quantityInput.value = currentValue - 1;
            }
        }

        // Color selection
        document.querySelectorAll('.color-option').forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
                // Add selected class to clicked option
                this.classList.add('selected');
            });
        });
        function toggleFavorite(productId) {
    fetch('/favorites/toggle', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(res => res.json())
    .then(data => {
        const icon = document.getElementById(`favorite-icon-${productId}`);
        const text = document.getElementById(`favorite-text-${productId}`);

        if (data.is_favorited) {
            icon.classList.add('favorited');
            text.innerText = 'Favorit';
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Produk telah ditambahkan ke favorit',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            icon.classList.remove('favorited');
            text.innerText = 'Tambah ke Favorit';
            Swal.fire({
                icon: 'info',
                title: 'Dihapus',
                text: 'Produk telah dihapus dari favorit',
                timer: 1500,
                showConfirmButton: false
            });
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat mengubah favorit',
        });
    });
}


        // Tab switching
        function showTab(tabName) {
            // Remove active class from all tabs and panes
            document.querySelectorAll('.tab-item').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // Show corresponding pane
            document.getElementById(tabName + '-pane').classList.add('active');
        }

        // Add to cart functionality
        function addToCart(productId) {
            const quantity = document.getElementById('quantity').value;
            
            @auth
                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: parseInt(quantity)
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

        function buyNow(productId) {
    const quantity = document.getElementById('quantity').value;

    @auth
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: parseInt(quantity)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect ke checkout setelah berhasil menambahkan
                window.location.href = '{{ route("checkout.index") }}';
            } else {
                alert('Gagal membeli produk: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat membeli produk');
        });
    @else
        alert('Silakan login terlebih dahulu untuk melakukan pembelian');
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
