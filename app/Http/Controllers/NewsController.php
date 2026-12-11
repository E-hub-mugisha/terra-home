<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $type = array_key_exists($request->query('type'), Post::TYPES) ? $request->query('type') : null;

        $posts = Post::published()
            ->with('author')
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.news.index', compact('posts', 'type'));
    }

    public function show(Request $request, string $slug): View
    {
        $post = Post::where('slug', $slug)->with('author')->firstOrFail();

        // Drafts and scheduled posts are only visible to admins (as a preview).
        abort_unless($post->isPublished() || $request->user()?->is_admin, 404);

        $related = Post::published()
            ->whereKeyNot($post->getKey())
            ->orderByRaw('type = ? desc', [$post->type])
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.news.show', compact('post', 'related'));
    }
}
