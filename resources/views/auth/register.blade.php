<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-person-plus fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">Create Account</h2>
            <p class="text-muted mt-2">Join FusionSight and grow your business</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-person me-2"></i>Full Name
                </label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="John Doe">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email Address
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="username"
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
                       name="password" required autocomplete="new-password"
                       placeholder="Create a strong password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Minimum 8 characters</small>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-shield-lock me-2"></i>Confirm Password
                </label>
                <input type="password" class="form-control"
                       name="password_confirmation" required autocomplete="new-password"
                       placeholder="Confirm your password">
            </div>

            <button type="submit" class="btn btn-primary-gradient w-100 mb-3">
                <i class="bi bi-person-plus me-2"></i>Register
            </button>

            <p class="text-center text-muted mb-0">
                Already have an account?
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: var(--secondary-blue);">
                    Sign in
                </a>
            </p>
        </form>

        <!-- Terms -->
        <div class="mt-4 text-center">
            <small class="text-muted">
                By registering, you agree to our
                <a href="#" class="text-decoration-none">Terms</a> and
                <a href="#" class="text-decoration-none">Privacy Policy</a>
            </small>
        </div>
    </div>
</x-guest-layout>
