<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published()->with(['category', 'author', 'tags']);

        if ($q = trim((string) $request->input('q'))) {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like));
        }

        $posts = $query->orderByDesc('is_featured')->orderByDesc('published_at')->latest('id')->paginate(9)->withQueryString();
        $categories = BlogCategory::query()->withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort_order')->orderBy('name')->get();
        $tags = BlogTag::query()->whereHas('posts', fn ($q) => $q->published())->orderBy('name')->limit(20)->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => null,
            'activeTag' => null,
        ]);
    }

    public function category(BlogCategory $category)
    {
        $posts = $category->posts()->published()->with(['category', 'author', 'tags'])->orderByDesc('published_at')->paginate(9);
        $categories = BlogCategory::query()->withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort_order')->orderBy('name')->get();
        $tags = BlogTag::query()->whereHas('posts', fn ($q) => $q->published())->orderBy('name')->limit(20)->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $category,
            'activeTag' => null,
        ]);
    }

    public function tag(BlogTag $tag)
    {
        $posts = $tag->posts()->published()->with(['category', 'author', 'tags'])->orderByDesc('published_at')->paginate(9);
        $categories = BlogCategory::query()->withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort_order')->orderBy('name')->get();
        $tags = BlogTag::query()->whereHas('posts', fn ($q) => $q->published())->orderBy('name')->limit(20)->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => null,
            'activeTag' => $tag,
        ]);
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->is_live || auth()->user()?->canAccessAdmin(), 404);

        $post->load(['category', 'author', 'tags']);
        if ($post->is_live) {
            $post->increment('views');
        }

        $related = BlogPost::published()
            ->with('category')
            ->whereKeyNot($post->id)
            ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = BlogPost::published()
                ->with('category')
                ->whereNotIn('id', [$post->id, ...$related->pluck('id')->all()])
                ->orderByDesc('published_at')
                ->limit(3 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        $articleSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $post->featured_image ? media_url($post->featured_image) : null,
            'datePublished' => ($post->published_at ?? $post->created_at)?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => setting('company_name', 'Borderless Priority Tours'),
            ],
        ]);

        return view('blog.show', compact('post', 'related', 'articleSchema'));
    }
}

