<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->with(['category', 'author']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('excerpt', 'like', "%$q%"));
        }
        $category = null;
        if ($request->filled('category')) {
            $category = BlogCategory::where('slug', $request->query('category'))->firstOrFail();
            $query->where('blog_category_id', $category->id);
        }
        if ($tag = $request->query('tag')) {
            $query->where('tags', 'like', '%"'.str_replace(['"', '%'], '', $tag).'"%');
        }

        $posts = $query->latest('published_at')->paginate(5)->withQueryString();

        return view('blog.index', array_merge(compact('posts', 'category'), $this->sidebar()));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_active && (! $post->published_at || $post->published_at->isPast()), 404);
        $post->load(['author', 'category']);

        $prev = Post::published()->where('published_at', '<', $post->published_at)->latest('published_at')->first();
        $next = Post::published()->where('published_at', '>', $post->published_at)->oldest('published_at')->first();
        $comments = $post->comments()->where('is_approved', true)->oldest()->get();

        return view('blog.show', compact('post', 'prev', 'next', 'comments'));
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validateWithBag('comment', [
            'name' => 'required|max:120',
            'email' => 'required|email|max:190',
            'body' => 'required|max:3000',
        ]);
        $post->comments()->create($data + ['is_approved' => false]);

        return back()->with('success', 'Thanks! Your comment will appear once approved.');
    }

    protected function sidebar(): array
    {
        $published = Post::published();

        return [
            'categories' => BlogCategory::withCount(['posts' => fn ($q) => $q->published()])->orderBy('name')->get(),
            'recent' => (clone $published)->latest('published_at')->take(3)->get(),
            'tags' => (clone $published)->pluck('tags')->flatten()->filter()->unique()->take(16)->values(),
            'gallery' => (clone $published)->whereNotNull('image')->latest('published_at')->take(12)->pluck('image'),
        ];
    }
}
