<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with('author')
            ->when($request->string('q')->trim()->value(), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->when(array_key_exists($request->query('type'), Post::TYPES), fn ($q) => $q->where('type', $request->query('type')))
            ->when($request->query('status'), fn ($q, $status) => match ($status) {
                'published' => $q->published(),
                'draft' => $q->whereNull('published_at'),
                'scheduled' => $q->where('published_at', '>', now()),
                default => $q,
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(Request $request): View
    {
        $type = array_key_exists($request->query('type'), Post::TYPES) ? $request->query('type') : 'blog';

        return view('admin.posts.form', ['post' => new Post(['type' => $type])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = new Post($this->validated($request));
        $post->user_id = $request->user()->id;
        $post->save();

        return redirect()->route('admin.posts.index')->with('status', "{$post->typeLabel()} \"{$post->title}\" saved.");
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.index')->with('status', "{$post->typeLabel()} \"{$post->title}\" updated.");
    }

    public function destroy(Post $post): RedirectResponse
    {
        Media::delete($post->cover_image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', "{$post->typeLabel()} \"{$post->title}\" deleted.");
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Post::TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover' => ['boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);

        $data['slug'] = Post::uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $post?->id);

        // Draft = no publish date. Published = the chosen date (future dates schedule it), else now.
        $data['published_at'] = $data['status'] === 'published'
            ? (filled($data['published_at'] ?? null) ? Date::parse($data['published_at']) : ($post?->published_at ?? now()))
            : null;

        if ($request->hasFile('cover_image')) {
            Media::delete($post?->cover_image);
            $data['cover_image'] = Media::store($request->file('cover_image'), 'posts');
        } elseif ($request->boolean('remove_cover')) {
            Media::delete($post?->cover_image);
            $data['cover_image'] = null;
        } else {
            unset($data['cover_image']);
        }

        unset($data['status'], $data['remove_cover']);

        return $data;
    }
}
