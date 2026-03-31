<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-shield-check fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">Set New Password</h2>
            <p class="text-muted mt-2">Create a strong password for your account</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email Address
                </label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email', $request->email) }}" required autofocus
                       readonly>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-lock me-2"></i>New Password
                </label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="new-password"
                       placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-shield-lock me-2"></i>Confirm Password
                </label>
                <input type="password" class="form-control"
                       name="password_confirmation" required autocomplete="new-password"
                       placeholder="Confirm new password">
            </div>

            <button type="submit" class="btn btn-primary-gradient w-100">
                <i class="bi bi-check-circle me-2"></i>Reset Password
            </button>
        </form>
    </div>
</x-guest-layout>
