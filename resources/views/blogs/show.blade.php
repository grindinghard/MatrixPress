<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $post->meta_title ?: $post->title }} - MatrixPress</title>
        <meta name="description" content="{{ $post->meta_description ?: $post->excerpt ?: Str::limit(strip_tags($post->content), 160) }}">
        @if($post->meta_keywords)
            <meta name="keywords" content="{{ $post->meta_keywords }}">
        @endif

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
                    <li><a href="/">Home</a></li>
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

        <!-- Article Header -->
        <article class="blog-article">
            <header class="article-header">
                <div class="container">
                    <div class="article-meta">
                        @if($post->category)
                            <a href="{{ route('blog.category', $post->category->slug) }}" 
                               class="article-category" 
                               style="color: {{ $post->category->color }}">
                                {{ $post->category->name }}
                            </a>
                        @endif
                        @if($post->is_featured)
                            <span class="featured-badge">Featured</span>
                        @endif
                    </div>
                    
                    <h1 class="article-title">{{ $post->title }}</h1>
                    
                    @if($post->excerpt)
                        <p class="article-excerpt">{{ $post->excerpt }}</p>
                    @endif
                    
                    <div class="article-info">
                        <div class="author-info">
                            @if($post->author->author_avatar)
                                <img src="{{ $post->author->author_avatar_url }}" 
                                     alt="{{ $post->author->author_name }}" 
                                     class="author-avatar">
                            @endif
                            <div class="author-details">
                                <a href="{{ route('author.profile', $post->author->id) }}" class="author-name">
                                    {{ $post->author->author_name }}
                                </a>
                                @if($post->author->author_tagline)
                                    <p class="author-tagline">{{ $post->author->author_tagline }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="article-stats">
                            <span class="publish-date">{{ $post->published_at->format('M j, Y') }}</span>
                            @if($post->reading_time)
                                <span class="reading-time">{{ $post->reading_time }} min read</span>
                            @endif
                            <span class="view-count">{{ number_format($post->views_count) }} views</span>
                        </div>
                    </div>
                </div>
            </header>

            @if($post->featured_image)
                <div class="article-featured-image">
                    <img src="{{ $post->featured_image_url }}" 
                         alt="{{ $post->featured_image_alt ?: $post->title }}"
                         class="featured-image">
                </div>
            @endif

            <!-- Article Content -->
            <div class="article-content">
                <div class="container">
                    <div class="content-wrapper">
                        <div class="article-body">
                            {!! $post->content !!}
                        </div>

                        @if($post->tags->isNotEmpty())
                            <div class="article-tags">
                                <h4>Tags</h4>
                                <div class="tag-list">
                                    @foreach($post->tags as $tag)
                                        <a href="{{ route('blog.tag', $tag->slug) }}" 
                                           class="tag-link" 
                                           style="border-color: {{ $tag->color }}; color: {{ $tag->color }}">
                                            #{{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Posts -->
        @if($relatedPosts->isNotEmpty())
            <section class="related-posts">
                <div class="container">
                    <h3 class="section-title">Related Posts</h3>
                    <div class="related-grid">
                        @foreach($relatedPosts as $relatedPost)
                            <article class="related-card">
                                @if($relatedPost->category)
                                    <span class="blog-category" style="color: {{ $relatedPost->category->color }}">
                                        {{ $relatedPost->category->name }}
                                    </span>
                                @endif
                                <h4 class="related-title">
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}">
                                        {{ $relatedPost->title }}
                                    </a>
                                </h4>
                                <p class="related-excerpt">
                                    {{ $relatedPost->excerpt ?: Str::limit(strip_tags($relatedPost->content), 100) }}
                                </p>
                                <div class="related-meta">
                                    <span class="related-author">{{ $relatedPost->author->author_name }}</span>
                                    <span class="related-date">{{ $relatedPost->published_at->diffForHumans() }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Back to Blogs -->
        <section class="back-to-blogs">
            <div class="container">
                <a href="{{ route('blogs.index') }}" class="btn btn-secondary">
                    ← Back to All Posts
                </a>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
