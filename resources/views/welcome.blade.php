<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>MatrixPress - Write Without Limits</title>
        <meta name="description" content="Break free from limitations. Master the skills that matter. Transform your mindset. Build your empire with MatrixPress - an extension of Escape Matrix Academy.">

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="/favicon.ico">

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
                    <li><a href="/" class="active">Home</a></li>
                    <li><a href="/blogs">Blogs</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/contact">Contact</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li><a href="#" class="btn btn-secondary">Write</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}" class="btn btn-primary">Get Started</a></li>
                        @endauth
                    @endif
                </ul>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-badge">
                        🚀 Join 1000+ Students Who Escaped the Matrix
                    </div>
                    <h1 class="hero-title">Write Without Limits</h1>
                    <p class="hero-subtitle">
                        Master the skills that matter. Transform your mindset. Build your empire.
                        The MatrixPress provides the tools, knowledge, and community to break free from ordinary.
                    </p>
                    <div class="hero-cta">
                        <a href="/register" class="btn btn-primary">Start Writing</a>
                        <a href="/blogs" class="btn btn-secondary">Browse Blogs</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Feed Section -->
        <section class="blog-feed">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Latest <span class="text-red">Insights</span></h2>
                    <p class="section-subtitle">
                        Discover transformative content from our community of rebels who broke free from limitation
                    </p>
                </div>

                <div class="blog-grid">
                    @if($featuredPost)
                        <!-- Featured Blog Post -->
                        <article class="blog-card featured">
                            <div class="featured-badge">Featured</div>
                            @if($featuredPost->category)
                                <span class="blog-category" style="color: {{ $featuredPost->category->color }}">
                                    {{ $featuredPost->category->name }}
                                </span>
                            @endif
                            <h3 class="blog-title">{{ $featuredPost->title }}</h3>
                            <p class="blog-excerpt">
                                {{ $featuredPost->excerpt ?: Str::limit(strip_tags($featuredPost->content), 200) }}
                            </p>
                            <div class="blog-meta">
                                <span class="blog-author">{{ $featuredPost->author->author_name }}</span>
                                <span class="blog-date">{{ $featuredPost->published_at->diffForHumans() }}</span>
                                <a href="{{ route('blog.show', $featuredPost->slug) }}" class="blog-read-more">Read More →</a>
                            </div>
                        </article>
                    @endif

                    <!-- Recent Blog Posts -->
                    @foreach($recentPosts as $post)
                        <article class="blog-card">
                            @if($post->category)
                                <span class="blog-category" style="color: {{ $post->category->color }}">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                            <h3 class="blog-title">{{ $post->title }}</h3>
                            <p class="blog-excerpt">
                                {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}
                            </p>
                            <div class="blog-meta">
                                <span class="blog-author">{{ $post->author->author_name }}</span>
                                <span class="blog-date">{{ $post->published_at->diffForHumans() }}</span>
                                <a href="{{ route('blog.show', $post->slug) }}" class="blog-read-more">Read More →</a>
                            </div>
                        </article>
                    @endforeach

                    @if($recentPosts->isEmpty() && !$featuredPost)
                        <div class="no-posts">
                            <h3>No posts available yet</h3>
                            <p>Check back soon for amazing content!</p>
                        </div>
                    @endif
                </div>

                <div class="load-more">
                    <a href="/blogs" class="btn btn-secondary">View All Posts</a>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
