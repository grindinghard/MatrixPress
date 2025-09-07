<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>My Posts - MatrixPress</title>
        <meta name="description" content="Manage your posts on MatrixPress - Write Without Limits.">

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
                    <li><a href="{{ route('posts.index') }}" class="active">Posts</a></li>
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

        <!-- Posts Management Section -->
        <section class="dashboard-section">
            <div class="container">
                <div class="dashboard-header">
                    <h1 class="dashboard-title">My Posts</h1>
                    <p class="dashboard-subtitle">
                        Manage your content and continue your journey to freedom.
                    </p>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filters and Search -->
                <div class="posts-filters">
                    <form method="GET" action="{{ route('posts.index') }}" class="filters-form">
                        <div class="filter-group">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search posts..." 
                                   class="form-input">
                        </div>
                        
                        <div class="filter-group">
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') === $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <select name="sort" class="form-select">
                                <option value="updated_at" {{ request('sort') === 'updated_at' ? 'selected' : '' }}>Last Updated</option>
                                <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date Created</option>
                                <option value="published_at" {{ request('sort') === 'published_at' ? 'selected' : '' }}>Date Published</option>
                                <option value="title" {{ request('sort') === 'title' ? 'selected' : '' }}>Title</option>
                                <option value="views_count" {{ request('sort') === 'views_count' ? 'selected' : '' }}>Views</option>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('posts.index') }}" class="btn btn-outline">Clear</a>
                        </div>
                    </form>
                </div>

                <!-- Posts Grid -->
                <div class="posts-grid">
                    @forelse($posts as $post)
                        <div class="post-card {{ $post->is_featured ? 'featured' : '' }}">
                            @if($post->featured_image)
                                <div class="post-image">
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt ?: $post->title }}">
                                </div>
                            @endif
                            
                            <div class="post-content">
                                <div class="post-meta">
                                    <span class="post-status status-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                                    @if($post->category)
                                        <span class="post-category" style="color: {{ $post->category->color }}">
                                            {{ $post->category->name }}
                                        </span>
                                    @endif
                                    @if($post->is_featured)
                                        <span class="post-featured">Featured</span>
                                    @endif
                                </div>

                                <h3 class="post-title">
                                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                </h3>

                                <p class="post-excerpt">{{ $post->excerpt }}</p>

                                <div class="post-stats">
                                    <span class="post-date">
                                        @if($post->published_at)
                                            Published {{ $post->published_at->diffForHumans() }}
                                        @else
                                            Updated {{ $post->updated_at->diffForHumans() }}
                                        @endif
                                    </span>
                                    <span class="post-views">{{ $post->views_count }} views</span>
                                    <span class="post-reading-time">{{ $post->reading_time }} min read</span>
                                </div>

                                <div class="post-tags">
                                    @foreach($post->tags as $tag)
                                        <span class="tag" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="post-actions">
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline">View</a>
                                    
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
                        </div>
                    @empty
                        <div class="empty-state">
                            <span class="empty-icon">📝</span>
                            <h4>No posts found</h4>
                            <p>Start writing your first post to see it here.</p>
                            <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Your First Post</a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($posts->hasPages())
                    <div class="pagination-wrapper">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </section>
    </body>
</html>
