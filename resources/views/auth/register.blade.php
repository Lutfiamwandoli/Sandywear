<x-register-layout>
    <div class="register-form">
        <!-- Registration Title -->
        <h1 class="register-title">Daftar</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" class="form-label">Nama</label>
                <input id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus 
                    autocomplete="name"
                    class="form-input"
                    placeholder="" />
                @if($errors->get('name'))
                    <div class="error-message">{{ implode(', ', $errors->get('name')) }}</div>
                @endif
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autocomplete="username"
                    class="form-input"
                    placeholder="" />
                @if($errors->get('email'))
                    <div class="error-message">{{ implode(', ', $errors->get('email')) }}</div>
                @endif
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password"
                    type="password"
                    name="password"
                    required 
                    autocomplete="new-password"
                    class="form-input"
                    placeholder="" />
                @if($errors->get('password'))
                    <div class="error-message">{{ implode(', ', $errors->get('password')) }}</div>
                @endif
            </div>

            <!-- Confirm Password Field -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input id="password_confirmation"
                    type="password"
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password"
                    class="form-input"
                    placeholder="" />
                @if($errors->get('password_confirmation'))
                    <div class="error-message">{{ implode(', ', $errors->get('password_confirmation')) }}</div>
                @endif
            </div>

            <!-- Register Button -->
            <button type="submit" class="register-button">
                Daftar
            </button>

            <!-- Login Link -->
            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </form>
    </div>
</x-register-layout>
