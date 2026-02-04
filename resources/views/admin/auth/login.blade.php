<x-guest-layout>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success mb-4" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <div class="w-100">
        <div class="text-center text-lg-start mb-4">
            <!-- சிறிய திரைகளில் மட்டும் லோகோவைக் காட்டவும் -->
            <div class="d-lg-none text-center mb-4">
                <img src="{{ asset('Admin/brand/logo.png') }}" alt="Admin Logo" style="width:70px; height:70px;">
            </div>
            <h2 class="fw-bolder mb-1">Admin Portal Login</h2>
            <p class="text-muted">Please enter your credentials to proceed.</p>
        </div>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4"> {{-- mb-3 ஐ mb-4 ஆக மாற்றப்பட்டுள்ளது --}}
                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                    <input id="email" type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
                </div>
                @error('email')
                    <div class="invalid-feedback d-block mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4"> {{-- mb-3 ஐ mb-4 ஆக மாற்றப்பட்டுள்ளது --}}
                <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input id="password" type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="••••••••••••">
                </div>
                 @error('password')
                    <div class="invalid-feedback d-block mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label" for="remember_me">
                        {{ __('Remember me') }}
                    </label>
                </div>
                @if (Route::has('admin.password.request'))
                    <a class="text-decoration-none small" href="{{ route('admin.password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                    <i class="fas fa-sign-in-alt me-2"></i> {{ __('Log In') }}
                </button>
            </div>
        </form>
        
        <div class="text-center mt-5"> {{-- mt-4 ஐ mt-5 ஆக மாற்றப்பட்டுள்ளது --}}
            <p class="text-muted small">&copy; {{ date('Y') }} World Tamil Academy. All rights reserved.</p>
        </div>
    </div>
</x-guest-layout>