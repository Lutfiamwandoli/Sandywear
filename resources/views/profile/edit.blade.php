<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Edit Profil</title>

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
<body class="edit-profile-page">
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
                <span class="fs-5 fw-bold">Edit Profil</span>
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
                            <img src="{{ $user->avatar 
                 ? asset('storage/' . $user->avatar) 
                 : 'https://via.placeholder.com/146x132/D9D9D9/000000?text=User' }}"
                                 alt="Profile Picture" 
                                 class="rounded-circle" 
                                 style="width: 146px; height: 132px; object-fit: cover;">
                        </div>
                        <div class="user-info">
                            <h5 class="mb-1">Hi, {{ $user->name }}</h5>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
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
                                <a href="{{ route('orders.index') }}" class="d-flex align-items-center text-decoration-none text-muted">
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
                                <a href="{{ route('profile.edit') }}" class="d-flex align-items-center text-decoration-none text-dark">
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

            <!-- Right Content - Edit Profile Form -->
            <div class="col-lg-8">
                <div class="edit-profile-content bg-white border rounded p-4">
                    <!-- Edit Profile Header -->
                    <div class="edit-profile-header mb-4">
                        <h4 class="mb-0">Edit</h4>
                    </div>

                    <!-- Profile Edit Form -->
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <!-- Avatar Section -->
                        <div class="avatar-section mb-4">
                            <h6 class="mb-3">Avatar</h6>
                            <div class="avatar-upload-container">
                                <div class="avatar-upload-box d-flex align-items-center justify-content-center border rounded" 
                                     style="width: 120px; height: 84px; background: rgba(217, 217, 217, 0.4); cursor: pointer;"
                                     onclick="document.getElementById('avatar-input').click();">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                                             alt="Current Avatar" 
                                             style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <i class="bi bi-plus-lg fs-1 text-muted"></i>
                                    @endif
                                </div>
                                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display: none;">
                            </div>
                        </div>

                        <!-- Name Field -->
                        <div class="form-group mb-4">
                            <label for="name" class="form-label fs-5 mb-2">Nama</label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required 
                                   style="border-radius: 10px; border: 1px solid #D9E1EC; padding: 12px 16px;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="form-group mb-4">
                            <label for="email" class="form-label fs-5 mb-2">Email</label>
                            <input type="email" 
                                   class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required 
                                   style="border-radius: 10px; border: 1px solid #D9E1EC; padding: 12px 16px;">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button type="submit" 
                                    class="btn btn-danger btn-lg w-100" 
                                    style="border-radius: 10px; padding: 15px; font-weight: 700; font-size: 24px;">
                                Kirim
                            </button>
                        </div>
                    </form>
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
                <div class="social-icons">
                    <a href="#" class="social-icon instagram-icon" aria-label="Instagram">
                        <div class="icon-placeholder"></div>
                    </a>
                    <a href="#" class="social-icon whatsapp-icon" aria-label="WhatsApp">
                        <div class="icon-placeholder"></div>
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

    <!-- JavaScript for Avatar Preview -->
    <script>
    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const avatarBox = document.querySelector('.avatar-upload-box');
                avatarBox.innerHTML = `<img src="${e.target.result}" alt="Avatar Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">`;
            };
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>
