<x-admin-layout>
    <x-slot name="header">
        <h1 class="dashboard-title">Pesanan</h1>
    </x-slot>

    <!-- Filter Box -->
    <div class="filter-box">
        <div class="filter-header">
            <h2>Filter</h2>
            <div class="filter-buttons">
                <a href="{{ route('admin.orders.index') }}">Reset</a>
                <button type="submit" form="filterForm">Cari</button>
            </div>
        </div>

        <form id="filterForm" method="GET" action="{{ route('admin.orders.index') }}">
            <div>
                <label>Nomor Pesanan</label>
                <input type="text" name="order_number" value="{{ request('order_number') }}">
            </div>
            <div>
                <label>Nama Pelanggan</label>
                <input type="text" name="customer_name" value="{{ request('customer_name') }}">
            </div>
            <div>
                <label>Email</label>
                <input type="text" name="email" value="{{ request('email') }}">
            </div>
            <div>
                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="{{ request('phone') }}">
            </div>

            <div>
                <label>Metode Pengiriman</label>
                <select name="shipping_method">
                    <option value="">Semua</option>
                    <option value="jne" {{ request('shipping_method')=='jne' ? 'selected' : '' }}>JNE</option>
                    <option value="jnt" {{ request('shipping_method')=='jnt' ? 'selected' : '' }}>J&T</option>
                    <option value="pos" {{ request('shipping_method')=='pos' ? 'selected' : '' }}>POS Indonesia</option>
                </select>
            </div>
            <div>
                <label>Metode Pembayaran</label>
                <select name="payment_method">
                    <option value="">Semua</option>
                    <option value="cod" {{ request('payment_method')=='cod' ? 'selected' : '' }}>COD</option>
                    <option value="transfer" {{ request('payment_method')=='transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="ewallet" {{ request('payment_method')=='ewallet' ? 'selected' : '' }}>E-Wallet</option>
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="">Semua</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status')==$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Total Pesanan</label>
                <input type="number" name="total" value="{{ request('total') }}">
            </div>

            <div id="date_from">
                <label>Dari</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div id="date_to">
                <label>Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}">
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="orders-table-container">
        <div class="orders-table-card">
            @if($orders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nomor Pesanan</th>
                                <th>Item Pesanan</th>
                                <th>Nama Pelanggan</th>
                                <th>Metode Pengiriman</th>
                                <th>Metode Pembayaran</th>
                                <th>Total Pesanan</th>
                                <th>Status</th>
                                <th>Waktu Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>#{{ $order->order_number }}</td>
                                    <td>{{ $order->orderItems->count() }} item(s)</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->shipping_method }}</td>
                                    <td>{{ $order->payment_method }}</td>
                                    <td>{{ $order->formatted_total_amount }}</td>
                                    <td>
                                        <span class="status-badge {{ $order->status }}">
                                            {{ $order->status_label }}
                                        </span>

                                        <!-- Form Ubah Status -->
                                        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" style="margin-top:5px;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="status-select">
                                                @foreach($statuses as $key => $label)
                                                    <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="view-btn">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @else
                <div class="no-orders">
                    <h3>No orders found</h3>
                    <p>No orders match your current filters.</p>
                </div>
            @endif
        </div>
    </div>

    <style>
        .filter-box { margin: 1rem 0; padding: 20px; background: rgba(217,217,217,0.25); border-radius: 8px; font-family: 'Inter', sans-serif; }
        .filter-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .filter-buttons a { background: #ccc; color: #000; text-decoration: none; padding: 6px 12px; border-radius: 4px; font-size: 14px; font-weight: 500; }
        .filter-buttons button { background: #1E5EFF; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500; }
        form { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px 24px; }
        form div { display: flex; flex-direction: column; }
        label { font-size: 14px; margin-bottom: 4px; color: #000; }
        input, select { height: 40px; padding: 0 12px; font-size: 14px; border: 1px solid #D9E1EC; border-radius: 4px; outline: none; }
        #date_from, #date_to { grid-column: span 2; }
        input:focus, select:focus { border-color: #1E5EFF; box-shadow: 0 0 0 2px rgba(30,94,255,0.2); }

        .orders-table-container { padding: 1rem 0; font-family: 'Inter', sans-serif; }
        .orders-table-card { background: #fff; border: 1px solid #E6E9F4; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem; }
        .orders-table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .orders-table th, .orders-table td { text-align: left; padding: 0.5rem 0.75rem; font-size: 14px; line-height: 20px; color: #131523; }
        .orders-table thead { background: #F9FAFB; border-bottom: 1px solid #E6E9F4; }
        .orders-table tbody tr:hover { background: #F3F4F6; }

        .status-badge { display: inline-block; padding: 0.2rem 0.5rem; font-size: 12px; font-weight: 500; border-radius: 4px; text-align: center; }
        .status-badge.pending { background: #FEF3C7; color: #B45309; }
        .status-badge.paid { background: #DBEAFE; color: #1D4ED8; }
        .status-badge.shipped { background: #EDE9FE; color: #7C3AED; }
        .status-badge.delivered { background: #DCFCE7; color: #059669; }
        .status-badge.cancelled { background: #FEE2E2; color: #B91C1C; }

        .status-select { margin-top: 4px; padding: 4px 8px; font-size: 12px; border-radius: 4px; border: 1px solid #D9E1EC; }
        .status-select:focus { outline: none; border-color: #1E5EFF; box-shadow: 0 0 0 2px rgba(30,94,255,0.2); }

        .view-btn { color: #3B82F6; text-decoration: none; font-size: 14px; }
        .view-btn:hover { text-decoration: underline; }

        .no-orders { text-align: center; padding: 3rem 1rem; color: #5A607F; }
        .no-orders h3 { font-weight: 500; color: #131523; margin-top: 1rem; }
        .no-orders p { margin-top: 0.25rem; font-size: 14px; }

        .pagination { margin-top: 1rem; display: flex; justify-content: flex-end; font-size: 14px; }
    </style>
</x-admin-layout>
