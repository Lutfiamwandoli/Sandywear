<x-admin-layout>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h1 class="dashboard-title" style="font-size:24px; font-weight:600;">Produk</h1>
            <a href="{{ route('admin.products.create') }}" 
               style="background:#2563EB; color:#fff; padding:8px 16px; border-radius:6px; font-size:14px; text-decoration:none; font-weight:500;">
                 Tambah
            </a>
        </div>

    <div class="py-12" style="max-width:1200px; margin:auto; font-family:'Inter', sans-serif;">

        <!-- Filters -->
<div style="background:rgba(217,217,217,0.25); padding:16px; border-radius:8px; margin-bottom:24px;">
    <form method="GET" action="{{ route('admin.products.index') }}">
        <div style="display:grid; grid-template-columns:repeat(5,1fr); gap:16px;">
            
            <!-- Nama Produk -->
            <div>
                <label style="font-size:14px; font-weight:500;">Nama Produk</label>
                <input type="text" name="name" value="{{ request('name') }}" placeholder="Cari nama produk"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>

            <!-- Kode Barang -->
            <div>
                <label style="font-size:14px; font-weight:500;">Kode Barang</label>
                <input type="text" name="code" value="{{ request('code') }}" placeholder="Cari kode barang"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>

            <!-- Kategori -->
            <div>
                <label style="font-size:14px; font-weight:500;">Kategori</label>
                <select name="category_id" style="width:100%; height:36px; border:1px solid #D9D9D9; border-radius:4px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Harga Min -->
            <div>
                <label style="font-size:14px; font-weight:500;">Harga Min</label>
                <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Rp Min"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>

            <!-- Harga Max -->
            <div>
                <label style="font-size:14px; font-weight:500;">Harga Max</label>
                <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Rp Max"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>
        </div>

        <!-- Waktu Pembuatan -->
        <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:16px; margin-top:16px;">
            <div>
                <label style="font-size:14px; font-weight:500;">Dari Tanggal</label>
                <input type="date" name="created_from" value="{{ request('created_from') }}"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>
            <div>
                <label style="font-size:14px; font-weight:500;">Sampai Tanggal</label>
                <input type="date" name="created_to" value="{{ request('created_to') }}"
                       style="width:100%; height:36px; padding:0 8px; border:1px solid #D9D9D9; border-radius:4px;">
            </div>
        </div>

        <div style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px;">
            <a href="{{ route('admin.products.index') }}" 
               style="background:#E5E7EB; padding:6px 12px; border-radius:4px; font-size:14px; text-decoration:none; color:#111;">
                Clear Filters
            </a>
            <button type="submit" style="background:#2563EB; color:#fff; padding:6px 12px; border-radius:4px; font-size:14px; border:none; cursor:pointer;">
                Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Products Table -->
<div style="overflow-x:auto; background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
    <table style="width:100%; border-collapse:collapse;">
        <thead style="background:#F3F4F6; text-align:left;">
            <tr>
                <th style="padding:12px; font-weight:600;">ID</th>
                <th style="padding:12px; font-weight:600;">Gambar</th>
                <th style="padding:12px; font-weight:600;">Nama Barang</th>
                <th style="padding:12px; font-weight:600;">Stok</th>
                <th style="padding:12px; font-weight:600;">Waktu Pembuatan</th>
                <th style="padding:12px; font-weight:600;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr style="border-bottom:1px solid #E5E7EB;">
                    <td style="padding:12px;">{{ $product->id }}</td>
                    <td style="padding:12px;">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('placeholder.png') }}" 
                             alt="{{ $product->name }}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
                    </td>
                    <td style="padding:12px;">{{ $product->name }}</td>
                    <td style="padding:12px;">
                        @if($product->stock>10)
                            <span style="color:#065F46; font-weight:600;">In Stock</span>
                        @elseif($product->stock>0)
                            <span style="color:#B45309; font-weight:600;">Low Stock</span>
                        @else
                            <span style="color:#B91C1C; font-weight:600;">Out of Stock</span>
                        @endif
                    </td>
                    <td style="padding:12px;">{{ $product->created_at->format('d M Y') }}</td>
                    <td style="padding:12px; display:flex; gap:8px;">
                        <a href="{{ route('admin.products.edit', $product) }}" 
                           style="flex:1; text-align:center; background:#F59E0B; color:#fff; padding:6px 0; border-radius:4px; font-size:14px; text-decoration:none;">
                            Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="flex:1;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                style="width:100%; background:#DC2626; color:#fff; padding:6px 0; border-radius:4px; font-size:14px; border:none; cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:40px; text-align:center; color:#6B7280;">
                        No products found.
                        <div style="margin-top:12px;">
                            <a href="{{ route('admin.products.create') }}" 
                               style="display:inline-block; background:#2563EB; color:#fff; padding:8px 16px; border-radius:4px; text-decoration:none;">
                                Add Product
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<!-- Pagination -->
<div style="margin-top:24px;">
    {{ $products->appends(request()->query())->links() }}
</div>

    
</x-admin-layout>
