<x-admin-layout>
    <div style="padding:24px;">
        <h2 style="font-size:20px; font-weight:600; margin-bottom:16px;">Pelanggan</h2>

        {{-- Filter --}}
        <div style="background:#fef2f2; padding:16px; border-radius:12px; margin-bottom:20px;">
            <h3 style="font-weight:500; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                <span style="font-size:18px;">🔎</span> Filter
            </h3>
            <form method="GET" action="{{ route('admin.customers.index') }}" 
                  style="display:flex; flex-wrap:wrap; gap:16px; align-items:flex-end;">
                <div style="display:flex; flex-direction:column; flex:1; min-width:180px;">
                    <label style="font-size:14px; color:#374151; margin-bottom:4px;">Nama</label>
                    <input type="text" name="name" value="{{ request('name') }}" placeholder="Nama"
                        style="padding:8px 12px; border:1px solid #d1d5db; border-radius:8px;">
                </div>
                <div style="display:flex; flex-direction:column; flex:1; min-width:180px;">
                    <label style="font-size:14px; color:#374151; margin-bottom:4px;">Email</label>
                    <input type="email" name="email" value="{{ request('email') }}" placeholder="Email"
                        style="padding:8px 12px; border:1px solid #d1d5db; border-radius:8px;">
                </div>
                <div style="display:flex; flex-direction:column; flex:1; min-width:180px;">
                    <label style="font-size:14px; color:#374151; margin-bottom:4px;">Waktu Pembuatan</label>
                    <div style="display:flex; gap:8px;">
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            style="padding:8px 12px; border:1px solid #d1d5db; border-radius:8px; flex:1;">
                        <span style="align-self:center;">-</span>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            style="padding:8px 12px; border:1px solid #d1d5db; border-radius:8px; flex:1;">
                    </div>
                </div>
                <div style="display:flex; gap:8px; margin-left:auto;">
                    <button type="submit"
                        style="background:#2563eb; color:white; padding:8px 16px; border-radius:8px; border:none; cursor:pointer;">
                        Cari
                    </button>
                    <a href="{{ route('admin.customers.index') }}"
                        style="background:#e5e7eb; color:#1f2937; padding:8px 16px; border-radius:8px; border:none; cursor:pointer; text-decoration:none;">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div style="background:#ffffff; box-shadow:0 2px 6px rgba(0,0,0,0.1); border-radius:12px; overflow:hidden;">
            <table style="width:100%; border-collapse:collapse;">
                <thead style="background:#f3f4f6;">
                    <tr>
                        <th style="padding:12px; text-align:left;">ID</th>
                        <th style="padding:12px; text-align:left;">Informasi Pelanggan</th>
                        <th style="padding:12px; text-align:left;">Waktu Pembuatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:12px;">{{ $customer->id }}</td>
                            <td style="padding:12px; display:flex; align-items:center; gap:12px;">
                                <img src="{{ $customer->avatar 
                                    ? asset('storage/' . $customer->avatar) 
                                    : asset('images/default-avatar.png') }}" 
                                    alt="avatar"
                                    style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                <div>
                                    <div style="font-weight:500;">{{ $customer->name }}</div>
                                    <div style="font-size:14px; color:#6b7280;">{{ $customer->email }}</div>
                                </div>
                            </td>
                            <td style="padding:12px;">{{ $customer->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding:12px; text-align:center; color:#6b7280;">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="display:flex; justify-content:center; margin-top:16px;">
            {{ $customers->links('vendor.pagination.custom') }}
        </div>
    </div>
</x-admin-layout>
