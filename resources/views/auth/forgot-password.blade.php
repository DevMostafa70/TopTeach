<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-key fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">Reset Password</h2>
            <p class="text-muted mt-2">
                Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success mb-4 rounded-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email Address
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autofocus
                       placeholder="your@email.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary-gradient w-100 mb-3">
                <i class="bi bi-send me-2"></i>Send Password Reset Link
            </button>

            <p class="text-center mb-0">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--secondary-blue);">
                    <i class="bi bi-arrow-left me-1"></i>Back to login
                </a>
            </p>
        </form>
    </div>
</x-guest-layout>
