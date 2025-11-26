<x-admin-layout>
    <h1 class="mb-4">Profil Admin</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4" style="max-width:600px;">
        <div class="d-flex align-items-center mb-3">
            <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://via.placeholder.com/80' }}" 
                 alt="Avatar" class="rounded-circle me-3" width="80" height="80">
            <div>
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="mb-0 text-muted">{{ $user->email }}</p>
            </div>
        </div>

        <hr>

        <div class="mb-3">
            <label class="form-label fw-bold">Nama</label>
            <p>{{ $user->name }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <p>{{ $user->email }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Nomor Telepon</label>
            <p>{{ $user->phone ?? '-' }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Alamat</label>
            <p>{{ $user->address ?? '-' }}</p>
        </div>

        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary mt-3">Edit Profil</a>
    </div>
</x-admin-layout>
