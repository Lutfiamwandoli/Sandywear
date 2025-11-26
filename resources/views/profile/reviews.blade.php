<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SandyWear') }} - Review</title>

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
<body class="reviews-page">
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
                <span class="fs-5 fw-bold">Review</span>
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
                                <a href="{{ route('reviews.index') }}" class="d-flex align-items-center text-decoration-none text-dark">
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
                                <a href="{{ route('profile.edit') }}" class="d-flex align-items-center text-decoration-none text-muted">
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

            <!-- Right Content - Reviews -->
            <div class="col-lg-8">
                <div class="reviews-content bg-white border rounded p-4">
                    <!-- Reviews Header -->
                    <div class="reviews-header mb-4">
                        <h4 class="mb-0">Review</h4>
                    </div>

                    <!-- Reviews List -->
                    @if($userReviews->count() > 0)
                        <div class="reviews-list">
                            @foreach($userReviews as $review)
                                <div class="review-item mb-4 p-4 border rounded" data-review-id="{{ $review->id }}">
                                    <div class="row">
                                        <!-- Product Image -->
                                        <div class="col-md-3">
                                            <div class="review-product-image">
                                                @if($review->product->image)
                                                    <img src="{{ asset('storage/' . $review->product->image) }}" 
                                                         alt="{{ $review->product->name }}" 
                                                         class="img-fluid rounded">
                                                @else
                                                    <div class="placeholder-image d-flex align-items-center justify-content-center bg-light rounded">
                                                        <span class="text-muted">No Image</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Review Content -->
                                        <div class="col-md-9">
                                            <div class="review-content">
                                                <!-- Product Name -->
                                                <h6 class="product-name mb-2">{{ $review->product->name }}</h6>
                                                
                                                <!-- Rating -->
                                                <div class="review-rating mb-2">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $review->rating)
                                                            <i class="bi bi-star-fill text-warning"></i>
                                                        @else
                                                            <i class="bi bi-star text-muted"></i>
                                                        @endif
                                                    @endfor
                                                    <span class="ms-2 text-muted">({{ $review->rating }}/5)</span>
                                                </div>

                                                <!-- Review Comment -->
                                                @if($review->comment)
                                                    <div class="review-comment mb-3">
                                                        <p class="mb-0">{{ $review->comment }}</p>
                                                    </div>
                                                @endif

                                                <!-- Review Date -->
                                                <div class="review-date mb-3">
                                                    <small class="text-muted">
                                                        Direview pada {{ $review->created_at->format('d M Y') }}
                                                    </small>
                                                </div>

                                                <!-- Action Buttons -->
                                                <div class="review-actions">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-primary me-2 btn-edit-review" 
                                                            data-review-id="{{ $review->id }}"
                                                            data-rating="{{ $review->rating }}"
                                                            data-comment="{{ $review->comment }}">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-danger btn-delete-review" 
                                                            data-review-id="{{ $review->id }}">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="empty-reviews text-center py-5">
                            <i class="bi bi-chat-dots display-1 text-muted mb-3"></i>
                            <h5 class="text-muted mb-3">Belum ada review</h5>
                            <p class="text-muted mb-4">Mulai berikan review untuk produk yang sudah Anda beli</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                Jelajahi Produk
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Review Modal -->
    <div class="modal fade" id="editReviewModal" tabindex="-1" aria-labelledby="editReviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editReviewModalLabel">Edit Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editReviewForm">
                        <input type="hidden" id="editReviewId">
                        
                        <!-- Rating -->
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating-input">
                                @for($i = 1; $i <= 5; $i++)
                                    <input type="radio" name="rating" value="{{ $i }}" id="edit_rating_{{ $i }}" class="d-none">
                                    <label for="edit_rating_{{ $i }}" class="rating-star" data-rating="{{ $i }}">
                                        <i class="bi bi-star"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <!-- Comment -->
                        <div class="mb-3">
                            <label for="editComment" class="form-label">Komentar</label>
                            <textarea class="form-control" id="editComment" rows="4" placeholder="Tulis review Anda..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveReviewBtn">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Review functionality -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit Review
        document.querySelectorAll('.btn-edit-review').forEach(button => {
            button.addEventListener('click', function() {
                const reviewId = this.getAttribute('data-review-id');
                const rating = this.getAttribute('data-rating');
                const comment = this.getAttribute('data-comment');
                
                document.getElementById('editReviewId').value = reviewId;
                document.getElementById('editComment').value = comment;
                
                // Set rating
                document.querySelectorAll('input[name="rating"]').forEach(input => {
                    input.checked = input.value == rating;
                });
                updateStarDisplay();
                
                // Show modal
                new bootstrap.Modal(document.getElementById('editReviewModal')).show();
            });
        });

        // Delete Review
        document.querySelectorAll('.btn-delete-review').forEach(button => {
            button.addEventListener('click', function() {
                const reviewId = this.getAttribute('data-review-id');
                
                if (confirm('Apakah Anda yakin ingin menghapus review ini?')) {
                    fetch(`/reviews/${reviewId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Remove the review item
                            const reviewItem = document.querySelector(`[data-review-id="${reviewId}"]`);
                            reviewItem.remove();
                            
                            // Check if no more reviews
                            const remainingReviews = document.querySelectorAll('.review-item');
                            if (remainingReviews.length === 0) {
                                location.reload(); // Reload to show empty state
                            }
                            
                            alert(data.message);
                        } else {
                            alert(data.message || 'Terjadi kesalahan');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus review');
                    });
                }
            });
        });

        // Save Review
        document.getElementById('saveReviewBtn').addEventListener('click', function() {
            const reviewId = document.getElementById('editReviewId').value;
            const rating = document.querySelector('input[name="rating"]:checked')?.value;
            const comment = document.getElementById('editComment').value;
            
            if (!rating) {
                alert('Silakan pilih rating');
                return;
            }
            
            fetch(`/reviews/${reviewId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    rating: rating,
                    comment: comment
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload(); // Reload to show updated review
                } else {
                    alert(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan review');
            });
        });

        // Rating star interaction
        document.querySelectorAll('.rating-star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                document.querySelector(`input[value="${rating}"]`).checked = true;
                updateStarDisplay();
            });
        });

        function updateStarDisplay() {
            const checkedRating = document.querySelector('input[name="rating"]:checked')?.value || 0;
            document.querySelectorAll('.rating-star').forEach((star, index) => {
                const starIcon = star.querySelector('i');
                if (index < checkedRating) {
                    starIcon.className = 'bi bi-star-fill text-warning';
                } else {
                    starIcon.className = 'bi bi-star text-muted';
                }
            });
        }
    });
    </script>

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
</body>
</html>
