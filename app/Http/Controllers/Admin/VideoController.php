<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $videos = Video::query()
            ->when($request->string('q')->trim()->value(), fn ($q, $term) => $q->where('title', 'like', "%{$term}%"))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.videos.index', compact('videos'));
    }

    public function create(): View
    {
        return view('admin.videos.form', ['video' => new Video(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $video = Video::create($this->validated($request));
        $this->keepSingleFeatured($video);

        return redirect()->route('admin.videos.index')->with('status', "Video \"{$video->title}\" added.");
    }

    public function edit(Video $video): View
    {
        return view('admin.videos.form', compact('video'));
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $video->update($this->validated($request, $video));
        $this->keepSingleFeatured($video);

        return redirect()->route('admin.videos.index')->with('status', "Video \"{$video->title}\" updated.");
    }

    public function destroy(Video $video): RedirectResponse
    {
        Media::delete($video->thumbnail);
        $video->delete();

        return redirect()->route('admin.videos.index')->with('status', "Video \"{$video->title}\" deleted.");
    }

    /** Only one video plays in the home hero. */
    private function keepSingleFeatured(Video $video): void
    {
        if ($video->is_featured) {
            Video::whereKeyNot($video->getKey())->where('is_featured', true)->update(['is_featured' => false]);
        }
    }

    private function validated(Request $request, ?Video $video = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] ??= 0;
        unset($data['remove_thumbnail']);

        if ($request->hasFile('thumbnail')) {
            Media::delete($video?->thumbnail);
            $data['thumbnail'] = Media::store($request->file('thumbnail'), 'videos');
        } elseif ($request->boolean('remove_thumbnail')) {
            Media::delete($video?->thumbnail);
            $data['thumbnail'] = null;
        } else {
            unset($data['thumbnail']);
        }

        return $data;
    }
}
