<x-register-layout>
    <div class="register-form">
        <!-- Login Title -->
        <h1 class="register-title">Masuk</h1>

        <!-- Session Status -->
        @if (session('status'))
            <div class="error-message" style="background: #f0fdf4; border-left-color: #16a34a; color: #16a34a;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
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
                    autocomplete="current-password"
                    class="form-input"
                    placeholder="" />
                @if($errors->get('password'))
                    <div class="error-message">{{ implode(', ', $errors->get('password')) }}</div>
                @endif
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <div style="display: flex; align-items: center;">
                    <input id="remember_me" type="checkbox" name="remember" style="margin-right: 0.5rem;">
                    <label for="remember_me" style="font-size: 1rem; color: #000;">Ingat saya</label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color: #D81316; text-decoration: none; font-size: 1rem;">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit" class="register-button">
                Masuk
            </button>

            <!-- Register Link -->
            <div class="login-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </div>
        </form>
    </div>
</x-register-layout>
