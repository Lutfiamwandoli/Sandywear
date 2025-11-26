<x-admin-layout>
    <div style="padding:24px;">
        <h2 style="font-size:20px; font-weight:600; margin-bottom:16px;">Review</h2>

        @if(session('success'))
            <div style="margin-bottom:16px; padding:12px; background:#bbf7d0; color:#166534; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:#ffffff; box-shadow:0 2px 6px rgba(0,0,0,0.1); border-radius:12px; overflow:hidden;">
            <table style="width:100%; border-collapse:collapse;">
                <thead style="background:#f3f4f6;">
                    <tr>
                        <th style="padding:12px; text-align:left;">ID</th>
                        <th style="padding:12px; text-align:left;">Nama</th>
                        <th style="padding:12px; text-align:left;">Produk</th>
                        <th style="padding:12px; text-align:left;">Rating</th>
                        <th style="padding:12px; text-align:left;">Ulasan</th>
                        <th style="padding:12px; text-align:left;">Tanggal</th>
                        <th style="padding:12px; text-align:left;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:12px;">{{ $review->id }}</td>
                            <td style="padding:12px;">{{ $review->user->name ?? '-' }}</td>
                            <td style="padding:12px;">
                                @if($review->product && $review->product->image ?? false)
                                    <img src="{{ asset('storage/' . $review->product->image) }}" style="width:40px; height:40px; object-fit:cover; border-radius:6px;" alt="produk">
                                @else
                                    {{ $review->product->name ?? '-' }}
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @for($i=1; $i<=5; $i++)
                                    @if($i <= $review->rating)
                                        <span style="color:#f59e0b;">★</span>
                                    @else
                                        <span style="color:#d1d5db;">★</span>
                                    @endif
                                @endfor
                            </td>
                            <td style="padding:12px;">{{ $review->comment }}</td>
                            <td style="padding:12px;">{{ $review->created_at->format('d M Y H:i') }}</td>
                            <td style="padding:12px;">
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Yakin hapus review ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button style="background:#ef4444; color:#ffffff; padding:6px 12px; border-radius:6px; font-size:14px; cursor:pointer; border:none;"
                                        onmouseover="this.style.background='#dc2626'"
                                        onmouseout="this.style.background='#ef4444'">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:12px; text-align:center; color:#6b7280;">
                                Belum ada review
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px;">
            {{ $reviews->links() }}
        </div>
    </div>
</x-admin-layout>
