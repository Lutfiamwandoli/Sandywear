<x-admin-layout>
        <h1 style="font-size:20px; font-weight:600; color:#1f2937;">Edit Produk</h1>

    <div style="padding:32px; max-width:1200px; margin:0 auto;">

        <!-- Notifikasi -->
        @if (session('success'))
            <div style="background-color:#d1fae5; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px; border:1px solid #10b981;">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div style="background-color:#fee2e2; color:#b91c1c; padding:12px 16px; border-radius:8px; margin-bottom:16px; border:1px solid #ef4444;">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background-color:#fef3c7; color:#92400e; padding:12px 16px; border-radius:8px; margin-bottom:16px; border:1px solid #fbbf24;">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns:2fr 1fr; gap:24px;">
            @csrf
            @method('PUT')

            <!-- Kolom Kiri -->
            <div style="display:flex; flex-direction:column; gap:24px;">
                <!-- Informasi Produk -->
                <div style="background:#fff; padding:24px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.1); display:flex; flex-direction:column; gap:16px;">
                    <div>
                        <label style="font-size:14px; font-weight:500; color:#374151;">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                               style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                    </div>

                    <div>
                        <label style="font-size:14px; font-weight:500; color:#374151;">Deskripsi Produk</label>
                        <textarea name="description" rows="3"
                                  style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div>
                        <label style="font-size:14px; font-weight:500; color:#374151;">Gambar</label>
                        <div style="margin-top:8px; border:2px dashed #d1d5db; border-radius:8px; padding:24px; text-align:center; color:#6b7280;">
                            <input type="file" name="image" id="image" style="display:none;" onchange="previewImage(this)">
                            <label for="image" style="cursor:pointer; color:#4f46e5; font-weight:500;">Klik untuk upload</label>
                            <p style="font-size:12px; color:#9ca3af; margin-top:4px;">PNG, JPG, GIF up to 2MB</p>
                        </div>
                        <div id="image-preview" style="margin-top:12px; {{ $product->image ? '' : 'display:none;' }}">
                            <img id="preview-img"
                                 src="{{ $product->image ? asset('storage/'.$product->image) : '' }}"
                                 style="height:100px; width:100px; object-fit:cover; border-radius:8px;">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">Harga</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                        </div>
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                        </div>
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;"
                                   placeholder="Biarkan kosong untuk auto-generate">
                        </div>
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">Kode Produk</label>
                            <input type="text" name="code" value="{{ old('code', $product->code) }}"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                        </div>
                    </div>
                </div>

                <!-- Variasi Produk -->
                <div style="background:#fff; padding:24px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                        <label style="font-size:14px; font-weight:500; color:#374151;">Perbedaan Pilihan Produk</label>
                        <label style="position:relative; display:inline-block; width:44px; height:24px;">
                            <input type="checkbox" id="toggle-options" style="opacity:0; width:0; height:0;">
                            <span style="position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background-color:#d1d5db; border-radius:24px; transition:.4s;"></span>
                            <span style="position:absolute; height:18px; width:18px; left:3px; bottom:3px; background-color:white; border-radius:50%; transition:.4s;"></span>
                        </label>
                    </div>
                    <div id="options-section" style="display:none; flex-direction:column; gap:16px;">
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">Ukuran</label>
                            <input type="text" name="sizes[]" value="{{ old('sizes.0') }}"
                                   placeholder="S, M, L, XL"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                        </div>
                        <div>
                            <label style="font-size:14px; font-weight:500; color:#374151;">Warna</label>
                            <input type="text" name="colors[]" value="{{ old('colors.0') }}"
                                   placeholder="Merah, Biru, Hitam"
                                   style="margin-top:6px; width:100%; padding:10px; border:1px solid #d1d5db; border-radius:8px; font-size:14px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div style="background:#fff; padding:24px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.1); display:flex; flex-direction:column; gap:12px;">
                <label style="font-size:14px; font-weight:500; color:#374151;">Kategori</label>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    @foreach($categories as $category)
                        <label style="display:flex; align-items:center; gap:8px; font-size:14px; color:#374151;">
                            <input type="radio" name="category_id" value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'checked' : '' }}>
                            {{ $category->name }}
                        </label>
                    @endforeach
                </div>
                <a href="{{ route('admin.categories.create') }}" style="margin-top:12px; font-size:14px; color:#4f46e5; font-weight:500;">Buat Kategori Baru</a>
            </div>

            <!-- Tombol -->
            <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:12px;">
                <a href="{{ route('admin.products.index') }}" style="background:#e5e7eb; color:#1f2937; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:500; text-decoration:none;">Cancel</a>
                <button type="submit" style="background:#2563eb; color:#fff; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:500; border:none; cursor:pointer;">Update</button>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        const toggle = document.getElementById('toggle-options');
        const optionsSection = document.getElementById('options-section');
        const toggleLabel = toggle.parentElement;
        toggle.addEventListener('change', function () {
            if (this.checked) {
                optionsSection.style.display = 'flex';
                toggleLabel.querySelector('span').style.backgroundColor = '#2563eb';
                toggleLabel.querySelectorAll('span')[1].style.transform = 'translateX(20px)';
            } else {
                optionsSection.style.display = 'none';
                toggleLabel.querySelector('span').style.backgroundColor = '#d1d5db';
                toggleLabel.querySelectorAll('span')[1].style.transform = 'translateX(0)';
            }
        });
    </script>
</x-admin-layout>
