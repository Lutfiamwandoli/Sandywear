<x-admin-layout>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="font-size:20px; font-weight:600; color:#1f2937; margin:0;">
            Category Management
        </h2>
        <a href="{{ route('admin.categories.create') }}" 
           style="background:#2563eb; color:white; padding:8px 16px; border-radius:6px; font-size:14px; font-weight:500; text-decoration:none;">
            Tambah
        </a>
    </div>

    <div style="background:white; border-radius:6px; box-shadow:0 1px 3px rgba(0,0,0,0.1); overflow:hidden;">
        @if(session('success'))
            <div style="background:#d1fae5; border:1px solid #10b981; color:#065f46; padding:10px; margin:10px; border-radius:6px;">
                {{ session('success') }}
            </div>
        @endif

        @if($categories->count() > 0)
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead style="background:#f9fafb;">
                    <tr>
                        <th style="padding:10px; text-align:left; font-weight:600; color:#6b7280;">Nama Kategori</th>
                        <th style="padding:10px; text-align:left; font-weight:600; color:#6b7280;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:10px; color:#111827;">{{ $category->name }}</td>
                            
                            <td style="padding:10px;">
                                <a href="{{ route('admin.categories.edit', $category) }}" 
                                   style="background:#3b82f6; color:white; padding:6px 12px; border-radius:4px; font-size:13px; text-decoration:none; margin-right:6px;">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" 
                                      style="display:inline;" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="background:#ef4444; color:white; padding:6px 12px; border:none; border-radius:4px; font-size:13px; cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align:center; padding:40px; color:#6b7280;">
                Tidak ada kategori ditemukan.
            </div>
        @endif
    </div>
</x-admin-layout>
