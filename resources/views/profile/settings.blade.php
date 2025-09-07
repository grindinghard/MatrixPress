<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Profile Settings - MatrixPress</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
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
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('profile.settings') }}" class="active">Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Profile Settings Section -->
        <section class="auth-section">
            <div class="container">
                <div class="auth-container" style="max-width: 800px;">
                    <div class="auth-card">
                        <div class="auth-header">
                            <h1 class="auth-title">Author Profile Settings</h1>
                            <p class="auth-subtitle">
                                Customize your author branding and public profile information.
                            </p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="auth-form">
                            @csrf

                            <!-- Basic Information -->
                            <div class="form-section">
                                <h3 class="form-section-title">Basic Information</h3>
                                
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input id="name" type="text" class="form-input @error('name') form-input-error @enderror" 
                                           name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input id="email" type="email" class="form-input @error('email') form-input-error @enderror" 
                                           name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="pen_name" class="form-label">Pen Name (Optional)</label>
                                    <input id="pen_name" type="text" class="form-input @error('pen_name') form-input-error @enderror" 
                                           name="pen_name" value="{{ old('pen_name', $user->pen_name) }}" 
                                           placeholder="Your author pseudonym">
                                    @error('pen_name')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                    <small class="form-help">This will be displayed as your author name on articles</small>
                                </div>
                            </div>

                            <!-- Author Branding -->
                            <div class="form-section">
                                <h3 class="form-section-title">Author Branding</h3>
                                
                                <div class="form-group">
                                    <label for="author_tagline" class="form-label">Author Tagline</label>
                                    <input id="author_tagline" type="text" class="form-input @error('author_tagline') form-input-error @enderror" 
                                           name="author_tagline" value="{{ old('author_tagline', $user->author_tagline) }}" 
                                           placeholder="Your motto or short description">
                                    @error('author_tagline')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="author_bio" class="form-label">Author Biography</label>
                                    <textarea id="author_bio" class="form-input @error('author_bio') form-input-error @enderror" 
                                              name="author_bio" rows="4" 
                                              placeholder="Tell readers about yourself, your expertise, and what drives your writing...">{{ old('author_bio', $user->author_bio) }}</textarea>
                                    @error('author_bio')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="website_url" class="form-label">Website URL</label>
                                    <input id="website_url" type="url" class="form-input @error('website_url') form-input-error @enderror" 
                                           name="website_url" value="{{ old('website_url', $user->website_url) }}" 
                                           placeholder="https://yourwebsite.com">
                                    @error('website_url')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Avatar Upload -->
                            <div class="form-section">
                                <h3 class="form-section-title">Profile Picture</h3>
                                
                                @if($user->author_avatar || $user->avatar)
                                    <div class="current-avatar">
                                        <img src="{{ $user->author_avatar_url }}" alt="Current Avatar" class="avatar-preview">
                                        <p class="form-help">Current profile picture</p>
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label for="author_avatar" class="form-label">Upload New Avatar</label>
                                    <input id="author_avatar" type="file" class="form-input @error('author_avatar') form-input-error @enderror" 
                                           name="author_avatar" accept="image/*">
                                    @error('author_avatar')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                    <small class="form-help">Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div class="form-section">
                                <h3 class="form-section-title">Social Media Links</h3>
                                
                                <div class="social-grid">
                                    <div class="form-group">
                                        <label for="twitter" class="form-label">Twitter</label>
                                        <input id="twitter" type="url" class="form-input @error('social_links.twitter') form-input-error @enderror" 
                                               name="social_links[twitter]" value="{{ old('social_links.twitter', $user->social_links['twitter'] ?? '') }}" 
                                               placeholder="https://twitter.com/username">
                                        @error('social_links.twitter')
                                            <span class="form-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="linkedin" class="form-label">LinkedIn</label>
                                        <input id="linkedin" type="url" class="form-input @error('social_links.linkedin') form-input-error @enderror" 
                                               name="social_links[linkedin]" value="{{ old('social_links.linkedin', $user->social_links['linkedin'] ?? '') }}" 
                                               placeholder="https://linkedin.com/in/username">
                                        @error('social_links.linkedin')
                                            <span class="form-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="github" class="form-label">GitHub</label>
                                        <input id="github" type="url" class="form-input @error('social_links.github') form-input-error @enderror" 
                                               name="social_links[github]" value="{{ old('social_links.github', $user->social_links['github'] ?? '') }}" 
                                               placeholder="https://github.com/username">
                                        @error('social_links.github')
                                            <span class="form-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="instagram" class="form-label">Instagram</label>
                                        <input id="instagram" type="url" class="form-input @error('social_links.instagram') form-input-error @enderror" 
                                               name="social_links[instagram]" value="{{ old('social_links.instagram', $user->social_links['instagram'] ?? '') }}" 
                                               placeholder="https://instagram.com/username">
                                        @error('social_links.instagram')
                                            <span class="form-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="facebook" class="form-label">Facebook</label>
                                        <input id="facebook" type="url" class="form-input @error('social_links.facebook') form-input-error @enderror" 
                                               name="social_links[facebook]" value="{{ old('social_links.facebook', $user->social_links['facebook'] ?? '') }}" 
                                               placeholder="https://facebook.com/username">
                                        @error('social_links.facebook')
                                            <span class="form-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-full">
                                    Update Profile
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-full">
                                    Back to Dashboard
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>
