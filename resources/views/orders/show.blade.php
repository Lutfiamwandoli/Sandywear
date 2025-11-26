<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Pesanan</title>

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
<body class="orders-page">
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
                <span class="fs-5 fw-bold">Pesanan</span>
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
                                <a href="#" class="d-flex align-items-center text-decoration-none text-muted">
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
                                <a href="#" class="d-flex align-items-center text-decoration-none text-muted">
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

            <!-- Content Pesanan -->
            <div class="col-lg-8">
                <div style="font-family: Arial, sans-serif; margin:20px;">

                  <h2 style="margin-bottom:15px;">Detail Pesanan</h2>

                  <!-- Ringkasan Pesanan -->
                  <table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                    <tr style="background:#f2f2f2;">
                      <th align="left">Nomor Pesanan</th>
                      <th align="left">Tanggal</th>
                      <th align="left">Total</th>
                      <th align="left">Status</th>
                    </tr>
                    <tr>
                      <td>{{ $order->order_number }}</td>
                      <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                      <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                      <td>{{ ucfirst($order->status) }}</td>
                    </tr>
                  </table>

                  <!-- Produk -->
                  <h3 style="margin-bottom:8px;">Produk</h3>
                  <table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                    <tr style="background:#f2f2f2;">
                      <th align="left">Produk</th>
                      <th align="center">Aksi</th>
                      <th align="center">Kuantitas</th>
                      <th align="right">Subtotal</th>
                    </tr>
                    @if($order->orderItems && $order->orderItems->count() > 0)
                      @foreach($order->orderItems as $item)
                      <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td align="center">
                          <!-- Tombol Review buka modal -->
                          <button 
                            style="display:inline-block; padding:6px 12px; background-color:#ff4d4f; color:#fff;
                                   border:none; border-radius:4px; font-size:13px; font-weight:500; cursor:pointer;" 
                            data-bs-toggle="modal" 
                            data-bs-target="#reviewModal{{ $item->id }}">
                            Review
                          </button>
                        </td>
                        <td align="center">{{ $item->quantity }}</td>
                        <td align="right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                      </tr>
                      @endforeach
                      <tr style="background:#fafafa;">
                        <td colspan="3" align="right"><strong>Total</strong></td>
                        <td align="right"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                      </tr>
                    @else
                      <tr>
                        <td colspan="4" align="center">Tidak ada item pada pesanan ini.</td>
                      </tr>
                    @endif
                  </table>

                  <!-- Alamat -->
                  <table border="1" cellspacing="0" cellpadding="12" width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                    <tr>
                      <td width="50%" valign="top">
                        <h3 style="margin-top:0;">Alamat Pengiriman</h3>
                        <p>{{ $order->shipping_address }}</p>
                      </td>
                      <td width="50%" valign="top">
                        <h3 style="margin-top:0;">Alamat Penagihan</h3>
                        <p>{{ $order->billing_address ?? $order->shipping_address }}</p>
                      </td>
                    </tr>
                  </table>

                  <!-- Informasi Pengiriman -->
                  <h3 style="margin-bottom:8px;">Informasi Pengiriman</h3>
                  <table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                    <tr style="background:#f2f2f2;">
                      <th align="left">Kode Pesanan</th>
                      <th align="left">Jasa Pengiriman</th>
                      <th align="left">Nomor Telpon</th>
                      <th align="left">Waktu</th>
                      <th align="left">Informasi</th>
                    </tr>
                    <tr>
                      <td>{{ $order->order_number }}</td>
                      <td>{{ $order->shipping_method ?? '-' }}</td>
                      <td>{{ $order->user->phone ?? '-' }}</td>
                      <td>{{ $order->shipping_time ?? '-' }}</td>
                      <td>{{ $order->shipping_info ?? '-' }}</td>
                    </tr>
                  </table>

<table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse;">
    <tr style="background:#f2f2f2;">
        <th align="left">Status</th>
        <th align="left">Tanggal</th>
    </tr>

    @if($order->statusHistories && $order->statusHistories->count() > 0)
        @foreach($order->statusHistories as $status)
            <tr>
                <td>
                    @php
                        $badgeClasses = [
                            'pending' => 'bg-warning',
                            'paid' => 'bg-info',
                            'shipped' => 'bg-primary',
                            'delivered' => 'bg-success',
                            'cancelled' => 'bg-danger',
                        ];
                        $statusLabels = [
                            'pending' => 'Belum dibayar',
                            'paid' => 'Dibayar',
                            'shipped' => 'Dikirim',
                            'delivered' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ];
                        $currentStatus = $status->status;
                    @endphp
                    <span class="badge {{ $badgeClasses[$currentStatus] ?? 'bg-secondary' }}">
                        {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                    </span>
                </td>
                <td>{{ $status->created_at->format('d-m-Y H:i') }}</td>
            </tr>
        @endforeach
    @else
        <!-- Tampilkan status sekarang walaupun belum ada history -->
        <tr>
            <td>
                @php
                    $badgeClasses = [
                        'pending' => 'bg-warning',
                        'paid' => 'bg-info',
                        'shipped' => 'bg-primary',
                        'delivered' => 'bg-success',
                        'cancelled' => 'bg-danger',
                    ];
                    $statusLabels = [
                        'pending' => 'Belum dibayar',
                        'paid' => 'Dibayar',
                        'shipped' => 'Dikirim',
                        'delivered' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                    $currentStatus = $order->status;
                @endphp
                <span class="badge {{ $badgeClasses[$currentStatus] ?? 'bg-secondary' }}">
                    {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                </span>
            </td>
            <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    @endif
</table>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Review -->
    @if($order->orderItems && $order->orderItems->count() > 0)
      @foreach($order->orderItems as $item)
      <div class="modal fade" id="reviewModal{{ $item->id }}" tabindex="-1" aria-labelledby="reviewModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content" style="padding:15px; border-radius:10px;">
            <div class="modal-header" style="border-bottom:1px solid #ddd;">
              <h5 class="modal-title" id="reviewModalLabel{{ $item->id }}">Review Produk</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; text-align: center; margin-bottom:20px;">
                <tr style="background:#f9f9f9;">
                  <th>Nomor Pesanan</th>
                  <th>Gambar Produk</th>
                  <th>Nama Produk</th>
                  <th>Spesifikasi Produk</th>
                </tr>
                <tr>
                  <td>{{ $order->order_number }}</td>
                  <td>
                    @if(!empty($item->product->image))
                      <img src="{{ asset('storage/'.$item->product->image) }}" width="80" style="border-radius:8px;">
                    @else
                      <span>-</span>
                    @endif
                  </td>
                  <td>{{ $item->product->name ?? '-' }}</td>
                  <td>{{ $item->product->sku ?? '-' }}</td>
                </tr>
              </table>

              <!-- Form Review -->
              <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item->product->id ?? '' }}">
                <input type="hidden" name="order_id" value="{{ $order->id }}">

                <label for="rating{{ $item->id }}" style="font-weight:bold;">Rating:</label><br>
                <select name="rating" id="rating{{ $item->id }}" required
                  style="margin:8px 0; padding:5px; border-radius:5px; border:1px solid #ccc;">
                  <option value="">Pilih Rating</option>
                  <option value="5">★★★★★</option>
                  <option value="4">★★★★</option>
                  <option value="3">★★★</option>
                  <option value="2">★★</option>
                  <option value="1">★</option>
                </select>

                <br>

                <label for="comment{{ $item->id }}" style="font-weight:bold;">Komentar:</label><br>
                <textarea name="comment" id="comment{{ $item->id }}" rows="4" 
                  style="width:100%; padding:8px; border-radius:5px; border:1px solid #ccc;"
                  placeholder="Tulis ulasan Anda di sini..."></textarea>

                <br><br>
                <button type="submit" class="btn btn-primary" style="background:#007bff; border:none; border-radius:5px; padding:8px 16px;">Kirim Review</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    @endif

</body>
</html>
