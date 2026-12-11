<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Video;
use App\Services\MarketplaceClient;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(MarketplaceClient $marketplace): View
    {
        return view('home', [
            'featured' => $marketplace->featuredProperties(),
            'homeFaqs' => Faq::active()->where('show_on_home', true)->ordered()->get(),
            'heroVideo' => Video::forHero(),
            // Video section: the featured video first, then the rest in display order.
            'videos' => Video::published()->orderByDesc('is_featured')->ordered()->limit(6)->get(),
            'latestPosts' => Post::published()->latest('published_at')->limit(3)->get(),
        ]);
    }
}
