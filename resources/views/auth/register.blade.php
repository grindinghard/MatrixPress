<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Get Started - MatrixPress</title>
        <meta name="description" content="Join MatrixPress - Write Without Limits. Create your account and start your journey to freedom.">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="/favicon.ico">

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-page">
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="/" class="navbar-brand">
                    Matrix<span class="text-red">Press</span>
                </a>
                <ul class="navbar-nav">
                    <li><a href="/">Home</a></li>
                    <li><a href="/blogs">Blogs</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </div>
        </nav>

        <!-- Auth Section -->
        <section class="auth-section">
            <div class="container">
                <div class="auth-container">
                    <div class="auth-card">
                        <div class="auth-header">
                            <h1 class="auth-title">Break Free from Limits</h1>
                            <p class="auth-subtitle">
                                Join thousands who escaped the matrix. Create your MatrixPress account and start writing without limits.
                            </p>
                        </div>

                        <!-- Register Form -->
                        <form method="POST" action="{{ route('register') }}" class="auth-form">
                            @csrf

                            <!-- Name Field -->
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name</label>
                                <input 
                                    id="name" 
                                    type="text" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus 
                                    autocomplete="name"
                                    class="form-input @error('name') form-input-error @enderror"
                                    placeholder="Enter your full name"
                                >
                                @error('name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input 
                                    id="email" 
                                    type="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    required 
                                    autocomplete="username"
                                    class="form-input @error('email') form-input-error @enderror"
                                    placeholder="Enter your email address"
                                >
                                @error('email')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input 
                                    id="password" 
                                    type="password" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password"
                                    class="form-input @error('password') form-input-error @enderror"
                                    placeholder="Create a strong password"
                                >
                                @error('password')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password Confirmation Field -->
                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input 
                                    id="password_confirmation" 
                                    type="password" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password"
                                    class="form-input"
                                    placeholder="Confirm your password"
                                >
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-full">
                                Create Your Account
                            </button>
                        </form>

                        <!-- Google OAuth -->
                        <div class="auth-divider">
                            <span>or</span>
                        </div>

                        <a href="{{ route('auth.google') }}" class="btn btn-google btn-full">
                            <svg class="google-icon" viewBox="0 0 24 24" width="20" height="20">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Sign up with Google
                        </a>

                        <!-- Auth Links -->
                        <div class="auth-links">
                            <p class="auth-switch">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="auth-link auth-link-primary">
                                    Login
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
