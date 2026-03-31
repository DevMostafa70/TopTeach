<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-stars fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">FusionSight</h2>
            <p class="text-muted mt-2">Welcome back! Sign in to your account</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4 rounded-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email Address
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="hello@fusionight.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-lock me-2"></i>Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password"
                       placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label text-muted" for="remember_me">
                        Remember me
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none small" style="color: var(--secondary-blue);">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary-gradient w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>

            <p class="text-center text-muted mb-0">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: var(--secondary-blue);">
                    Create account
                </a>
            </p>
        </form>

        <!-- Demo credentials hint -->
        <div class="mt-4 pt-3 border-top text-center">
            <small class="text-muted">
                <i class="bi bi-info-circle"></i> Demo: admin@fusionight.com / password
            </small>
        </div>
    </div>
</x-guest-layout>
