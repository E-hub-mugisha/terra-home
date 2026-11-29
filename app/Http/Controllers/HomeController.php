<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceClient;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(MarketplaceClient $marketplace): View
    {
        return view('home', [
            'featured' => $marketplace->featuredProperties(),
        ]);
    }
}
