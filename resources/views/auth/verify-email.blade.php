<x-guest-layout>
    <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="bi bi-envelope-check fs-1 text-gradient"></i>
            <h2 class="mt-3 fw-bold gradient-brand">Verify Your Email</h2>
            <p class="text-muted mt-2">
                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-4 rounded-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif

        <div class="d-flex flex-column gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary-gradient w-100">
                    <i class="bi bi-envelope-paper me-2"></i>Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-accent w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Log Out
                </button>
            </form>
        </div>

        <div class="mt-4 text-center">
            <small class="text-muted">
                <i class="bi bi-info-circle"></i> Didn't receive the email? Check your spam folder
            </small>
        </div>
    </div>
</x-guest-layout>
