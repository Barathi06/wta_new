@extends('layouts.app')

@section('content')
    <!-- Banner -->

    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">உலகத்தமிழ்க் கல்விக்கழக உள்நுழைவு</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">உலகத்தமிழ்க் கல்விக்கழக உள்நுழைவு
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <!-- Login Form -->
    <div class="form-card mt-5 mb-5 w-50" data-aos="fade-up">
        <h4 class="text-center mb-5 text-info default_cursor_land"><i class="fas fa-lock me-2"></i> உள்நுழை / Login</h4>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-section icon-input">
                <i class="fas fa-envelope me-2"></i>
                <x-input-label for="email" :value="__('மின்னஞ்சல் / Email')" class="form-label" />
                <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required  />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="form-section icon-input">
                <i class="fas fa-lock me-2"></i>
                <x-input-label for="password" :value="__('கடவுச்சொல் / Password')" class="form-label" />
                <x-text-input id="password" class="form-control" type="password" name="password" required  />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="form-section">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="me-2" name="remember">
                    <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                @if (Route::has('password.request'))
                    <a class="text-sm custom-color" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <button type="submit" class="btn btn-info">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </div>
@endsection
