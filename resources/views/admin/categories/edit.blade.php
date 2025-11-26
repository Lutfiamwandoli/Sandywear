<x-admin-layout>
    <!-- Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 style="font-weight:600; font-size:20px; color:#1f2937; margin:0;">
            Edit Kategori
        </h2>
        <a href="{{ route('admin.categories.index') }}" 
           style="background:#4b5563; color:white; padding:8px 16px; border-radius:6px; font-size:14px; font-weight:500; text-decoration:none;">
            Back to Categories
        </a>
    </div>

    <!-- Container -->
    <div style="padding:48px 0; background:#fffaf9; min-height:100vh;">
        <div style="max-width:768px; margin:0 auto;">

            <!-- Card -->
            <div style="background:white; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); overflow:hidden;">
                <div style="padding:24px;">
                    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Category Name -->
                        <div style="margin-bottom:20px;">
                            <label for="name" style="display:block; font-weight:600; margin-bottom:6px; color:#374151;">
                                Nama Kategori
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required autofocus
                                style="width:100%; padding:8px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:14px;" />
                            @error('name')
                                <p style="color:#dc2626; font-size:13px; margin-top:4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div style="display:flex; justify-content:flex-end; gap:12px; padding-top:16px; border-top:1px solid #e5e7eb;">
                            <a href="{{ route('admin.categories.index') }}" 
                               style="background:#e5e7eb; color:#374151; padding:8px 16px; border-radius:6px; font-size:14px; text-decoration:none;">
                                Cancel
                            </a>
                            <button type="submit" 
                                    style="background:#2563eb; color:white; padding:8px 16px; border:none; border-radius:6px; font-size:14px; font-weight:500; cursor:pointer;">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</x-admin-layout>
