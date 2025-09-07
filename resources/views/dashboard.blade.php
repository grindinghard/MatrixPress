<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Dashboard - MatrixPress</title>
        <meta name="description" content="Your MatrixPress dashboard - Write Without Limits. Manage your content and continue your journey to freedom.">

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
                    <li><a href="{{ route('dashboard') }}" class="active">Dashboard</a></li>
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

        <!-- Dashboard Section -->
        <section class="dashboard-section">
            <div class="container">
                <div class="dashboard-header">
                    <h1 class="dashboard-title">Welcome back, {{ Auth::user()->name }}!</h1>
                    <p class="dashboard-subtitle">
                        Ready to continue writing without limits? Your MatrixPress dashboard is your command center.
                    </p>
                </div>

                <div class="dashboard-grid">
                    <!-- Quick Stats -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3 class="card-title">Your Stats</h3>
                        </div>
                        <div class="card-content">
                            <div class="stat-item">
                                <span class="stat-number">{{ Auth::user()->published_posts_count }}</span>
                                <span class="stat-label">Posts Published</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ Auth::user()->draft_posts_count }}</span>
                                <span class="stat-label">Drafts</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ Auth::user()->posts->sum('views_count') }}</span>
                                <span class="stat-label">Total Views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3 class="card-title">Quick Actions</h3>
                        </div>
                        <div class="card-content">
                            <a href="{{ route('posts.create') }}" class="action-btn">
                                <span class="action-icon">✍️</span>
                                <span class="action-text">Write New Post</span>
                            </a>
                            <a href="{{ route('posts.index', ['status' => 'draft']) }}" class="action-btn">
                                <span class="action-icon">📝</span>
                                <span class="action-text">View Drafts</span>
                            </a>
                            <a href="{{ route('posts.index') }}" class="action-btn">
                                <span class="action-icon">📚</span>
                                <span class="action-text">Manage Posts</span>
                            </a>
                            <a href="{{ route('profile.settings') }}" class="action-btn">
                                <span class="action-icon">⚙️</span>
                                <span class="action-text">Profile Settings</span>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="dashboard-card dashboard-card-wide">
                        <div class="card-header">
                            <h3 class="card-title">Recent Activity</h3>
                        </div>
                        <div class="card-content">
                            @php
                                $recentPosts = Auth::user()->posts()->latest()->take(5)->get();
                            @endphp

                            @if($recentPosts->count() > 0)
                                <div class="recent-posts">
                                    @foreach($recentPosts as $post)
                                        <div class="recent-post-item">
                                            <div class="recent-post-info">
                                                <h5 class="recent-post-title">
                                                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                                </h5>
                                                <div class="recent-post-meta">
                                                    <span class="post-status status-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                                                    <span class="post-date">{{ $post->updated_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                            <div class="recent-post-actions">
                                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline">Edit</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('posts.index') }}" class="btn btn-outline">View All Posts</a>
                                </div>
                            @else
                                <div class="empty-state">
                                    <span class="empty-icon">📄</span>
                                    <h4>No activity yet</h4>
                                    <p>Start writing your first post to see your activity here.</p>
                                    <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Your First Post</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>
</html>
