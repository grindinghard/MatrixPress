<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display the homepage with recent blog posts.
     */
    public function homepage()
    {
        // Get featured post
        $featuredPost = Post::published()
            ->featured()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at')
            ->first();

        // Get recent posts (excluding featured if exists)
        $recentPostsQuery = Post::published()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at');

        if ($featuredPost) {
            $recentPostsQuery->where('id', '!=', $featuredPost->id);
        }

        $recentPosts = $recentPostsQuery->take(6)->get();

        return view('welcome', compact('featuredPost', 'recentPosts'));
    }

    /**
     * Display the blogs index page with filtering and pagination.
     */
    public function index(Request $request)
    {
        $query = Post::published()->with(['author', 'category', 'tags']);

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'oldest':
                $query->oldest('published_at');
                break;
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')->latest('published_at');
                break;
            default: // latest
                $query->latest('published_at');
                break;
        }

        // Pagination
        $posts = $query->paginate(12)->withQueryString();

        // Get categories and tags for filters
        $categories = Category::active()
            ->whereHas('posts', function ($q) {
                $q->published();
            })
            ->withCount(['posts' => function ($q) {
                $q->published();
            }])
            ->ordered()
            ->get();

        $tags = Tag::active()
            ->whereHas('posts', function ($q) {
                $q->published();
            })
            ->withCount(['posts' => function ($q) {
                $q->published();
            }])
            ->ordered()
            ->get();

        return view('blogs.index', compact('posts', 'categories', 'tags', 'sortBy'));
    }

    /**
     * Display a specific blog post.
     */
    public function show($slug)
    {
        $post = Post::published()
            ->with(['author', 'category', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment view count
        $post->increment('views_count');

        // Get related posts
        $relatedPosts = Post::published()
            ->with(['author', 'category'])
            ->where('id', '!=', $post->id)
            ->where(function ($query) use ($post) {
                if ($post->category_id) {
                    $query->where('category_id', $post->category_id);
                }
                if ($post->tags->isNotEmpty()) {
                    $query->orWhereHas('tags', function ($q) use ($post) {
                        $q->whereIn('tags.id', $post->tags->pluck('id'));
                    });
                }
            })
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blogs.show', compact('post', 'relatedPosts'));
    }

    /**
     * Display posts by category.
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(12);

        return view('blogs.category', compact('category', 'posts'));
    }

    /**
     * Display posts by tag.
     */
    public function tag($slug)
    {
        $tag = Tag::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $posts = Post::published()
            ->with(['author', 'category', 'tags'])
            ->whereHas('tags', function ($q) use ($tag) {
                $q->where('tags.id', $tag->id);
            })
            ->latest('published_at')
            ->paginate(12);

        return view('blogs.tag', compact('tag', 'posts'));
    }

    /**
     * Display the About page.
     */
    public function about()
    {
        return view('about');
    }
}
