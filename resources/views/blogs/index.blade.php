<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>All Blogs - MatrixPress</title>
        <meta name="description" content="Explore all blog posts on MatrixPress - Write Without Limits. Discover insights on technology, business, mindset, and more.">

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
                    <li><a href="/blogs" class="active">Blogs</a></li>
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

        <!-- Header Section -->
        <section class="blogs-header">
            <div class="container">
                <div class="blogs-header-content">
                    <h1 class="blogs-title">All Blog Posts</h1>
                    <p class="blogs-subtitle">
                        Discover insights, strategies, and knowledge to break free from limitations
                    </p>
                </div>
            </div>
        </section>

        <!-- Filters and Search -->
        <section class="blogs-filters">
            <div class="container">
                <div class="filters-wrapper">
                    <!-- Search -->
                    <div class="search-box">
                        <form method="GET" action="{{ route('blogs.index') }}">
                            <input type="text" 
                                   name="search" 
                                   placeholder="Search posts..." 
                                   value="{{ request('search') }}"
                                   class="search-input">
                            <button type="submit" class="search-btn">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                            </button>
                            @foreach(request()->except(['search', 'page']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                        </form>
                    </div>

                    <!-- Sort Options -->
                    <div class="sort-options">
                        <select name="sort" onchange="updateSort(this.value)" class="sort-select">
                            <option value="latest" {{ $sortBy === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ $sortBy === 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="popular" {{ $sortBy === 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="featured" {{ $sortBy === 'featured' ? 'selected' : '' }}>Featured First</option>
                        </select>
                    </div>
                </div>

                <!-- Category Filters -->
                @if($categories->isNotEmpty())
                    <div class="category-filters">
                        <div class="filter-label">Categories:</div>
                        <div class="filter-tags">
                            <a href="{{ route('blogs.index', array_merge(request()->except(['category', 'page']), [])) }}" 
                               class="filter-tag {{ !request('category') ? 'active' : '' }}">
                                All
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('blogs.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" 
                                   class="filter-tag {{ request('category') === $category->slug ? 'active' : '' }}"
                                   style="border-color: {{ $category->color }}">
                                    {{ $category->name }} ({{ $category->posts_count }})
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tag Filters -->
                @if($tags->isNotEmpty())
                    <div class="tag-filters">
                        <div class="filter-label">Tags:</div>
                        <div class="filter-tags">
                            @foreach($tags as $tag)
                                <a href="{{ route('blogs.index', array_merge(request()->except('page'), ['tag' => $tag->slug])) }}" 
                                   class="filter-tag small {{ request('tag') === $tag->slug ? 'active' : '' }}"
                                   style="border-color: {{ $tag->color }}">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Blog Posts Grid -->
        <section class="blogs-content">
            <div class="container">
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
                                            <span class="blog-author">{{ $post->author->author_name }}</span>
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

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="no-posts">
                        <h3>No posts found</h3>
                        <p>
                            @if(request()->hasAny(['search', 'category', 'tag']))
                                Try adjusting your filters or 
                                <a href="{{ route('blogs.index') }}" class="text-red">view all posts</a>
                            @else
                                Check back soon for amazing content!
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </section>

        @include('partials.footer')

        <script>
            function updateSort(sortValue) {
                const url = new URL(window.location);
                url.searchParams.set('sort', sortValue);
                url.searchParams.delete('page'); // Reset to first page
                window.location.href = url.toString();
            }
        </script>
    </body>
</html>
