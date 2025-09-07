<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Edit Post - MatrixPress</title>
        <meta name="description" content="Edit your post on MatrixPress - Write Without Limits.">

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

        <!-- Edit Post Section -->
        <section class="dashboard-section">
            <div class="container">
                <div class="dashboard-header">
                    <h1 class="dashboard-title">Edit Post</h1>
                    <p class="dashboard-subtitle">
                        Update your content and continue your journey to freedom.
                    </p>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 1.5rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Post Form -->
                <div class="post-form-container">
                    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" class="post-form">
                        @csrf
                        @method('PUT')

                        <div class="form-grid">
                            <!-- Main Content Column -->
                            <div class="form-main">
                                <!-- Title -->
                                <div class="form-group">
                                    <label for="title" class="form-label">Title *</label>
                                    <input type="text" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $post->title) }}" 
                                           class="form-input" 
                                           placeholder="Enter your post title..."
                                           required>
                                </div>

                                <!-- Slug -->
                                <div class="form-group">
                                    <label for="slug" class="form-label">Slug (URL)</label>
                                    <input type="text" 
                                           id="slug" 
                                           name="slug" 
                                           value="{{ old('slug', $post->slug) }}" 
                                           class="form-input" 
                                           placeholder="auto-generated-from-title">
                                    <small class="form-help">Leave empty to auto-generate from title</small>
                                </div>

                                <!-- Excerpt -->
                                <div class="form-group">
                                    <label for="excerpt" class="form-label">Excerpt</label>
                                    <textarea id="excerpt" 
                                              name="excerpt" 
                                              class="form-textarea" 
                                              rows="3" 
                                              placeholder="Brief description of your post...">{{ old('excerpt', $post->excerpt) }}</textarea>
                                    <small class="form-help">Optional. Will be auto-generated from content if left empty.</small>
                                </div>

                                <!-- Content -->
                                <div class="form-group">
                                    <label for="content" class="form-label">Content *</label>
                                    <textarea id="content"
                                              name="content"
                                              class="matrix-wysiwyg">{{ old('content', $post->content) }}</textarea>
                                </div>
                            </div>

                            <!-- Sidebar Column -->
                            <div class="form-sidebar">
                                <!-- Publish Settings -->
                                <div class="sidebar-card">
                                    <h3 class="sidebar-title">Publish Settings</h3>
                                    
                                    <div class="form-group">
                                        <label for="status" class="form-label">Status</label>
                                        <select id="status" name="status" class="form-select">
                                            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                                            <option value="scheduled" {{ old('status', $post->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        </select>
                                    </div>

                                    <div class="form-group" id="published-at-group" style="{{ old('status', $post->status) === 'scheduled' ? 'display: block;' : 'display: none;' }}">
                                        <label for="published_at" class="form-label">Publish Date</label>
                                        <input type="datetime-local" 
                                               id="published_at" 
                                               name="published_at" 
                                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}" 
                                               class="form-input">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-checkbox">
                                            <input type="checkbox" 
                                                   name="is_featured" 
                                                   value="1" 
                                                   {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                            Featured Post
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-checkbox">
                                            <input type="checkbox" 
                                                   name="allow_comments" 
                                                   value="1" 
                                                   {{ old('allow_comments', $post->allow_comments) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                            Allow Comments
                                        </label>
                                    </div>
                                </div>

                                <!-- Category & Tags -->
                                <div class="sidebar-card">
                                    <h3 class="sidebar-title">Category & Tags</h3>
                                    
                                    <div class="form-group">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select id="category_id" name="category_id" class="form-select">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) === $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Tags</label>
                                        <div class="tags-container">
                                            @foreach($tags as $tag)
                                                <label class="tag-checkbox">
                                                    <input type="checkbox" 
                                                           name="tags[]" 
                                                           value="{{ $tag->id }}"
                                                           {{ in_array($tag->id, old('tags', $post->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                    <span class="tag-label" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}">
                                                        {{ $tag->name }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- Featured Image -->
                                <div class="sidebar-card">
                                    <h3 class="sidebar-title">Featured Image</h3>
                                    
                                    @if($post->featured_image)
                                        <div class="current-image">
                                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt }}" style="width: 100%; border-radius: 6px; margin-bottom: 1rem;">
                                        </div>
                                    @endif
                                    
                                    <div class="form-group">
                                        <label for="featured_image" class="form-label">{{ $post->featured_image ? 'Replace Image' : 'Image' }}</label>
                                        <input type="file" 
                                               id="featured_image" 
                                               name="featured_image" 
                                               class="form-file" 
                                               accept="image/*">
                                        <small class="form-help">Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="featured_image_alt" class="form-label">Alt Text</label>
                                        <input type="text" 
                                               id="featured_image_alt" 
                                               name="featured_image_alt" 
                                               value="{{ old('featured_image_alt', $post->featured_image_alt) }}" 
                                               class="form-input" 
                                               placeholder="Describe the image...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Post</button>
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-outline">View Post</a>
                            <a href="{{ route('posts.index') }}" class="btn btn-outline">Back to Posts</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <script>
            // Auto-generate slug from title (only if slug is empty)
            document.getElementById('title').addEventListener('input', function() {
                const slugField = document.getElementById('slug');
                if (!slugField.value) {
                    const title = this.value;
                    const slug = title.toLowerCase()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-')
                        .trim('-');
                    slugField.value = slug;
                }
            });

            // Show/hide publish date based on status
            document.getElementById('status').addEventListener('change', function() {
                const publishedAtGroup = document.getElementById('published-at-group');
                if (this.value === 'scheduled') {
                    publishedAtGroup.style.display = 'block';
                } else {
                    publishedAtGroup.style.display = 'none';
                }
            });


        </script>
    </body>
</html>
