<x-admin-layout>
    <div style="padding:20px;">
        <h1 style="margin-bottom:20px;">Dashboard</h1>

        <!-- Cards Section -->
        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:24px;">
            @php
                $cards = [
                    ['label' => 'Total Pesanan', 'value' => $totalOrders, 'icon' => 'Shop.png'],
                    ['label' => 'Total Produk', 'value' => $totalProducts, 'icon' => 'Bag.png'],
                    ['label' => 'Total Pelanggan', 'value' => $totalCustomers, 'icon' => 'User.png'],
                    ['label' => 'Total Pendapatan', 'value' => "Rp " . number_format($totalRevenue, 0, ',', '.'), 'icon' => 'Diamond.png']
                ];
            @endphp

            @foreach ($cards as $card)
            <div style="border:1px solid #E6E9F4; border-radius:12px; background:#fff; padding:16px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <p style="font-size:20px; font-weight:700; color:#131523; margin:0;">{{ $card['value'] }}</p>
                    <p style="font-size:13px; color:#5A607F; margin:0;">{{ $card['label'] }}</p>
                </div>
                <img src="{{ asset('icons/' . $card['icon']) }}" alt="{{ $card['label'] }} Icon" style="width:28px; height:28px;">
            </div>
            @endforeach
        </div>

        <!-- Charts & Top Products Section -->
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:16px;">
            <!-- Orders Chart -->
            <div style="border:1px solid #E6E9F4; border-radius:12px; background:#fff; padding:16px;">
                <h4 style="margin-bottom:12px; font-size:15px; font-weight:600; color:#131523;">Tren Penjualan</h4>
                <div style="height:250px;">
                    <canvas id="ordersChart"></canvas>
                </div>
            </div>

            <!-- Top Products -->
            <div style="border:1px solid #E6E9F4; border-radius:12px; background:#fff; padding:16px;">
                <h4 style="margin-bottom:12px; font-size:15px; font-weight:600; color:#131523;">Produk Terlaris</h4>
                <div style="max-height:250px; overflow-y:auto;">
                    @foreach($topProducts as $product)
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #F1F3F9;">
                            <div style="display:flex; align-items:center;">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/36' }}" 
                                     alt="{{ $product->name }}" 
                                     style="width:36px; height:36px; border-radius:4px; margin-right:12px; object-fit:cover;">
                                <span style="font-size:14px; font-weight:500; color:#131523;">{{ $product->name }}</span>
                            </div>
                            <span style="font-size:14px; color:#5A607F;">{{ $product->order_items_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ordersChartCtx = document.getElementById('ordersChart');
        if (ordersChartCtx) {
            const ordersChart = new Chart(ordersChartCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($ordersChartData['labels']),
                    datasets: [{
                        label: 'Pendapatan',
                        data: @json($ordersChartData['data']),
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let value = context.raw;
                                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    </script>
    @endpush
</x-admin-layout>
