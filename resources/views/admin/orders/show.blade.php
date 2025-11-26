<x-admin-layout>
    <x-slot name="header">
        <h2 class="page-title">Pesanan</h2>
    </x-slot>

    <div class="container">
        <!-- Informasi Pesanan -->
        <div class="card info-card">
            <h3>Informasi Pesanan</h3>
            <div class="info-grid">
                <div><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</div>
                <div><strong>Nama Pelanggan:</strong> {{ $order->user->name }}</div>
                <div><strong>Waktu Pemesanan:</strong> {{ $order->created_at->format('Y-m-d H:i:s') }}</div>
                <div>
                    <strong>Status:</strong> 
                    <span class="status {{ $order->status }}">
                        {{ $order->status_label }}
                    </span>
                </div>
                <div><strong>Total Pesanan:</strong> {{ $order->formatted_total_amount }}</div>
                <div><strong>Metode Pembayaran:</strong> {{ $order->payment_method_label ?? '-' }}</div>
                <div><strong>Metode Pengiriman:</strong> {{ $order->shipping_method_label ?? '-' }}</div>
                <div><strong>Email:</strong> {{ $order->user->email }}</div>
            </div>
        </div>

        <!-- Item Pesanan -->
        <div class="card">
            <h3>Item Pesanan</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Pesanan</th>
                        <th>Kode Barang</th>
                        <th>Jumlah Barang</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="product-cell">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                            @else
                                <div class="placeholder-img">No Image</div>
                            @endif
                            <span>{{ $item->product->name }}</span>
                        </td>
                        <td>{{ $item->product->sku ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td>Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right"><strong>Total Pesanan:</strong></td>
                        <td><strong>{{ $order->formatted_total_amount }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

       <!-- Alamat -->
<div class="card">
    <h3>Alamat Pengiriman</h3>
    @php
        // Ambil alamat default user
        $shippingAddress = $order->user->addresses()->firstWhere('is_default', 1) ?? $order->user->addresses()->first();
    @endphp

    @if($shippingAddress)
        <div style="text-align: center; line-height: 1.5; padding-left: 8px;">
            <strong>Nama : {{ $shippingAddress->name }}</strong><br>
            No hp: {{ $shippingAddress->phone }}<br>
            Alamat Pengiriman : {{ $shippingAddress->address_line_1 }} {{ $shippingAddress->address_line_2 }}<br>
            {{ $shippingAddress->city }}, {{ $shippingAddress->state }}, {{ $shippingAddress->country }} ({{ $shippingAddress->postal_code }})
        </div>
    @else
        <p style="color:red; text-align:left;">Alamat tidak tersedia</p>
    @endif
</div>


        <!-- Informasi Pengiriman -->
        <div class="card">
            <h3>Informasi Pengiriman</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Perusahaan Ekspres</th>
                        <th>Nomor Resi</th>
                        <th>Waktu Pembuatan</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>{{ $order->shipping_method_label ?? '-' }}</td>
                        <td>{{ $order->tracking_number ?? '-' }}</td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $order->operator ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Komentar Pesanan -->
        <div class="card">
            <h3>Komentar Pesanan</h3>
            <p>{{ $order->customer_note ?? 'Tidak ada komentar' }}</p>
        </div>

        <!-- Riwayat Status -->
        <div class="card">
            <h3>Riwayat Status</h3>
            <table>
                <thead>
                    <tr>
                        <th>Riwayat Status</th>
                        <th>Komentar</th>
                        <th>Waktu Pembaruan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $order->status_label }}</td>
                        <td>{{ $order->admin_note ?? '-' }}</td>
                        <td>{{ $order->updated_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        body { font-family: 'Inter', sans-serif; background:#f9f9f9; }
        .container { max-width: 1024px; margin: auto; padding: 20px; }
        h2.page-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 20px; }
        .card { background:#fff; padding:20px; margin-bottom:20px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); }
        h3 { font-size:1.125rem; font-weight:500; margin-bottom:15px; color:#111827; }

        .info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .status.pending { background:#fef3c7; color:#b45309; padding:2px 8px; border-radius:9999px; }
        .status.paid { background:#dbeafe; color:#1e40af; padding:2px 8px; border-radius:9999px; }
        .status.shipped { background:#ede9fe; color:#6b21a8; padding:2px 8px; border-radius:9999px; }
        .status.delivered { background:#dcfce7; color:#166534; padding:2px 8px; border-radius:9999px; }
        .status.cancelled { background:#fee2e2; color:#991b1b; padding:2px 8px; border-radius:9999px; }

        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; font-size:0.875rem; }
        th { background:#f3f4f6; color:#6b7280; text-transform:uppercase; }
        .text-right { text-align:right; }

        .product-cell { display:flex; align-items:center; gap:10px; }
        .product-cell img { width:50px; height:50px; object-fit:cover; border-radius:6px; }
        .placeholder-img { width:50px; height:50px; background:#e5e7eb; display:flex; align-items:center; justify-content:center; border-radius:6px; font-size:0.7rem; color:#9ca3af; }

        .address-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }

        @media (max-width: 768px) {
            .info-grid { grid-template-columns: repeat(2, 1fr); }
            .address-grid { grid-template-columns: 1fr; }
        }
    </style>
</x-admin-layout>
