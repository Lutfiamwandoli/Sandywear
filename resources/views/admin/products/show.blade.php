<x-admin-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 style="font-weight:600; font-size:1.25rem; color:#1f2937; line-height:1.75rem;">
                {{ $product->name }}
            </h2>
            <div style="display:flex; gap:0.5rem;">
                
                <a href="{{ route('admin.products.edit', $product) }}"
                   style="background-color:#2563eb; color:white; padding:0.5rem 1rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; text-decoration:none;"
                   onmouseover="this.style.backgroundColor='#1d4ed8'" onmouseout="this.style.backgroundColor='#2563eb'">
                    Edit Product
                </a>
                <a href="{{ route('admin.products.index') }}"
                   style="background-color:#4b5563; color:white; padding:0.5rem 1rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; text-decoration:none;"
                   onmouseover="this.style.backgroundColor='#374151'" onmouseout="this.style.backgroundColor='#4b5563'">
                    Back to Products
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding-top:3rem; padding-bottom:3rem; max-width:1120px; margin:0 auto;">
        <div style="display:flex; flex-wrap:wrap; gap:1.5rem;">
            <!-- Product Details -->
            <div style="flex:2 1 0%; min-width:0; display:flex; flex-direction:column; gap:1.5rem;">
                <div style="background-color:white; box-shadow:0 1px 2px rgba(0,0,0,0.05); border-radius:0.5rem; overflow:hidden;">
                    <div style="padding:1.5rem; display:flex; flex-direction:row; gap:1.5rem;">
                        <!-- Image -->
                        <div style="flex-shrink:0;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height:12rem; width:12rem; object-fit:cover; border-radius:0.5rem;">
                            @else
                                <div style="height:12rem; width:12rem; background-color:#e5e7eb; border-radius:0.5rem; display:flex; align-items:center; justify-content:center;">
                                    <svg style="height:4rem; width:4rem; color:#9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Info -->
                        <div style="flex:1; min-width:0;">
                            <h3 style="font-size:1.5rem; font-weight:700; color:#111827; margin-bottom:0.5rem;">{{ $product->name }}</h3>

                            <div style="display:flex; flex-wrap:wrap; gap:1rem; margin-bottom:1rem;">
                                <div style="flex:1 1 45%;">
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Category</label>
                                    <p style="margin-top:0.25rem; font-size:0.875rem; color:#111827;">{{ $product->category->name }}</p>
                                </div>
                                <div style="flex:1 1 45%;">
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Price</label>
                                    <p style="margin-top:0.25rem; font-size:1.125rem; font-weight:700; color:#111827;">{{ $product->formatted_price }}</p>
                                </div>
                                <div style="flex:1 1 45%;">
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Stock</label>
                                    <div style="margin-top:0.25rem; display:flex; align-items:center; gap:0.5rem;">
                                        <span style="font-size:0.875rem; font-weight:500; color:#111827;">{{ $product->stock }}</span>
                                        <span style="padding:0.125rem 0.5rem; font-size:0.75rem; font-weight:600; border-radius:9999px; color:@if($product->stock>10) #166534; @elseif($product->stock>0) #78350f; @else #7f1d1d; @endif; background-color:@if($product->stock>10) #d1fae5; @elseif($product->stock>0) #fef3c7; @else #fecaca; @endif;">
                                            @if($product->stock>10) In Stock @elseif($product->stock>0) Low Stock @else Out of Stock @endif
                                        </span>
                                    </div>
                                </div>
                                <div style="flex:1 1 45%;">
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Created</label>
                                    <p style="margin-top:0.25rem; font-size:0.875rem; color:#111827;">{{ $product->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            <div>
                                <label style="font-size:0.875rem; font-weight:500; color:#374151;">Description</label>
                                <div style="margin-top:0.25rem; font-size:0.875rem; color:#111827; white-space:pre-line;">
                                    {!! nl2br(e($product->description)) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div style="flex:1 1 0%; display:flex; flex-direction:column; gap:1.5rem;">
                <!-- Quick Actions -->
                <div style="background-color:white; box-shadow:0 1px 2px rgba(0,0,0,0.05); border-radius:0.5rem; overflow:hidden;">
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:0.75rem;">
                        <a href="{{ route('admin.products.edit', $product) }}" 
                           style="text-align:center; background-color:#2563eb; color:white; padding:0.5rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; text-decoration:none;"
                           onmouseover="this.style.backgroundColor='#1d4ed8'" onmouseout="this.style.backgroundColor='#2563eb'">
                            Edit Product
                        </a>
                        <a href="{{ route('products.show', $product) }}" target="_blank"
                           style="text-align:center; background-color:#16a34a; color:white; padding:0.5rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; text-decoration:none;"
                           onmouseover="this.style.backgroundColor='#15803d'" onmouseout="this.style.backgroundColor='#16a34a'">
                            View on Store
                        </a>
                        <button onclick="toggleStockForm()" 
                                style="background-color:#ca8a04; color:white; padding:0.5rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; border:none; cursor:pointer;"
                                onmouseover="this.style.backgroundColor='#b45309'" onmouseout="this.style.backgroundColor='#ca8a04'">
                            Update Stock
                        </button>
                    </div>
                </div>

                <!-- Stock Form -->
                <div id="stock-form" style="display:none; background-color:white; box-shadow:0 1px 2px rgba(0,0,0,0.05); border-radius:0.5rem; overflow:hidden;">
                    <div style="padding:1.5rem;">
                        <form action="{{ route('admin.products.update-stock', $product) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div style="display:flex; flex-direction:column; gap:1rem;">
                                <div>
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Action</label>
                                    <select name="action" required style="width:100%; padding:0.5rem; border-radius:0.375rem; border:1px solid #d1d5db;">
                                        <option value="set">Set to</option>
                                        <option value="add">Add</option>
                                        <option value="subtract">Subtract</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size:0.875rem; font-weight:500; color:#374151;">Amount</label>
                                    <input type="number" name="stock" min="0" required style="width:100%; padding:0.5rem; border-radius:0.375rem; border:1px solid #d1d5db;">
                                </div>
                                <div style="display:flex; gap:0.5rem;">
                                    <button type="submit" style="flex:1; background-color:#2563eb; color:white; padding:0.5rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; border:none; cursor:pointer;"
                                            onmouseover="this.style.backgroundColor='#1d4ed8'" onmouseout="this.style.backgroundColor='#2563eb'">
                                        Update
                                    </button>
                                    <button type="button" onclick="toggleStockForm()" style="flex:1; background-color:#d1d5db; color:#111827; padding:0.5rem; border-radius:0.375rem; font-size:0.875rem; font-weight:500; border:none; cursor:pointer;"
                                            onmouseover="this.style.backgroundColor='#9ca3af'" onmouseout="this.style.backgroundColor='#d1d5db'">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function toggleStockForm() {
            const form = document.getElementById('stock-form');
            form.style.display = (form.style.display === 'none') ? 'block' : 'none';
        }
    </script>
</x-admin-layout>
