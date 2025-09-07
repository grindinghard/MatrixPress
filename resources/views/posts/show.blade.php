<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $post->seo_title }} - MatrixPress</title>
        <meta name="description" content="{{ $post->seo_description }}">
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
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('posts.index') }}">Posts</a></li>
                    <li><a href="{{ route('posts.create') }}" class="btn btn-secondary">Write</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Post Content Section -->
        <section class="post-section">
            <div class="container">
                <!-- Post Header -->
                <div class="post-header">
                    <div class="post-meta-top">
                        @if($post->category)
                            <span class="post-category" style="color: {{ $post->category->color }}">
                                {{ $post->category->name }}
                            </span>
                        @endif
                        <span class="post-status status-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                        @if($post->is_featured)
                            <span class="post-featured">Featured</span>
                        @endif
                    </div>

                    <h1 class="post-title">{{ $post->title }}</h1>

                    <div class="post-meta">
                        <div class="author-info">
                            <img src="{{ $post->author->author_avatar_url }}" alt="{{ $post->author->author_name }}" class="author-avatar">
                            <div class="author-details">
                                <span class="author-name">{{ $post->author->author_name }}</span>
                                <div class="post-stats">
                                    @if($post->published_at)
                                        <span class="post-date">Published {{ $post->published_at->format('M j, Y') }}</span>
                                    @else
                                        <span class="post-date">Last updated {{ $post->updated_at->format('M j, Y') }}</span>
                                    @endif
                                    <span class="post-reading-time">{{ $post->reading_time }} min read</span>
                                    <span class="post-views">{{ $post->views_count }} views</span>
                                </div>
                            </div>
                        </div>

                        <div class="post-actions">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-primary">Edit</a>
                            
                            <form method="POST" action="{{ route('posts.toggle-status', $post) }}" style="display: inline;">
                                @csrf
                                @if($post->status === 'published')
                                    <button type="submit" class="btn btn-sm btn-warning">Unpublish</button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-success">Publish</button>
                                @endif
                            </form>

                            <form method="POST" action="{{ route('posts.duplicate', $post) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-secondary">Duplicate</button>
                            </form>

                            <form method="POST" action="{{ route('posts.destroy', $post) }}" style="display: inline;" 
                                  onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>

                    @if($post->tags->count() > 0)
                        <div class="post-tags">
                            @foreach($post->tags as $tag)
                                <span class="tag" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}">
                                    {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Featured Image -->
                @if($post->featured_image)
                    <div class="post-featured-image">
                        <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt ?: $post->title }}">
                    </div>
                @endif

                <!-- Post Content -->
                <div class="post-content">
                    @if($post->excerpt)
                        <div class="post-excerpt">
                            <p>{{ $post->excerpt }}</p>
                        </div>
                    @endif

                    <div class="post-body">
                        {!! $post->content !!}
                    </div>
                </div>

                <!-- Post Footer -->
                <div class="post-footer">
                    <div class="post-navigation">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline">← Back to Posts</a>
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">Edit Post</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Success Message -->
        @if(session('success'))
            <div class="floating-alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </body>
</html>
