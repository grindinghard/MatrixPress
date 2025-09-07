@php
    use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $user->author_name }} - Author Profile - MatrixPress</title>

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
                    @if (Route::has('login'))
                        @auth
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}" class="btn btn-primary">Get Started</a></li>
                        @endauth
                    @endif
                </ul>
            </div>
        </nav>

        <!-- Author Profile Section -->
        <section class="author-profile-section">
            <div class="container">
                <div class="author-profile-header">
                    <div class="author-avatar-large">
                        <img src="{{ $user->author_avatar_url }}" alt="{{ $user->author_name }}" class="author-avatar-img">
                    </div>
                    <div class="author-info">
                        <h1 class="author-name">{{ $user->author_name }}</h1>
                        @if($user->author_tagline)
                            <p class="author-tagline">{{ $user->author_tagline }}</p>
                        @endif
                        @if($user->author_bio)
                            <div class="author-bio">
                                <p>{{ $user->author_bio }}</p>
                            </div>
                        @endif
                        
                        <!-- Social Links -->
                        @if($user->social_links && count($user->social_links) > 0)
                            <div class="author-social">
                                @foreach($user->social_links as $platform => $url)
                                    @if($url)
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="social-link">
                                            <span class="social-icon">
                                                @switch($platform)
                                                    @case('twitter')
                                                        🐦
                                                        @break
                                                    @case('linkedin')
                                                        💼
                                                        @break
                                                    @case('github')
                                                        💻
                                                        @break
                                                    @case('instagram')
                                                        📷
                                                        @break
                                                    @case('facebook')
                                                        📘
                                                        @break
                                                    @default
                                                        🔗
                                                @endswitch
                                            </span>
                                            {{ ucfirst($platform) }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if($user->website_url)
                            <div class="author-website">
                                <a href="{{ $user->website_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                                    Visit Website
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Author Articles Section -->
                <div class="author-articles">
                    <div class="section-header">
                        <h2 class="section-title">Articles by {{ $user->author_name }}</h2>
                        <p class="section-subtitle">Discover the latest insights and stories</p>
                    </div>

                    @if($posts->isNotEmpty())
                        <div class="blog-grid">
                            @foreach($posts as $post)
                                <article class="blog-card {{ $post->is_featured ? 'featured' : '' }}">
                                    @if($post->is_featured)
                                        <div class="featured-badge">Featured</div>
                                    @endif

                                    @if($post->featured_image)
                                        <div class="blog-image">
                                            <img src="{{ $post->featured_image_url }}"
                                                 alt="{{ $post->featured_image_alt ?: $post->title }}"
                                                 loading="lazy">
                                        </div>
                                    @endif

                                    <div class="blog-content">
                                        @if($post->category)
                                            <span class="blog-category" style="color: {{ $post->category->color }}">
                                                {{ $post->category->name }}
                                            </span>
                                        @endif

                                        <h3 class="blog-title">
                                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                        </h3>

                                        <p class="blog-excerpt">
                                            {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}
                                        </p>

                                        <div class="blog-meta">
                                            <div class="blog-author-info">
                                                <span class="blog-date">{{ $post->published_at->diffForHumans() }}</span>
                                            </div>
                                            <div class="blog-stats">
                                                @if($post->reading_time)
                                                    <span class="reading-time">{{ $post->reading_time }} min read</span>
                                                @endif
                                                <span class="view-count">{{ number_format($post->views_count) }} views</span>
                                            </div>
                                            <a href="{{ route('blog.show', $post->slug) }}" class="blog-read-more">Read More →</a>
                                        </div>

                                        @if($post->tags->isNotEmpty())
                                            <div class="blog-tags">
                                                @foreach($post->tags->take(3) as $tag)
                                                    <span class="blog-tag" style="color: {{ $tag->color }}">
                                                        #{{ $tag->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty state when no articles -->
                        <div class="empty-state">
                            <span class="empty-icon">📝</span>
                            <h4>No articles yet</h4>
                            <p>{{ $user->author_name }} hasn't published any articles yet. Check back soon!</p>
                            @auth
                                @if(Auth::id() === $user->id)
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Write Your First Article</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
