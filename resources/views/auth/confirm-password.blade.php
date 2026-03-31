<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-shield-exclamation fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">Confirm Password</h2>
            <p class="text-muted mt-2">
                This is a secure area of the application. Please confirm your password before continuing.
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-lock me-2"></i>Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password"
                       placeholder="Enter your password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary-gradient w-100">
                <i class="bi bi-check2-circle me-2"></i>Confirm
            </button>
        </form>
    </div>
</x-guest-layout>
