<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const MONTHS = 6;

    public function __invoke(): View
    {
        $monthStart = now()->startOfMonth();
        $since = now()->startOfMonth()->subMonths(self::MONTHS - 1);

        $stats = [
            [
                'label' => 'Users', 'icon' => 'bi-people', 'tone' => 'navy', 'route' => 'admin.users.index',
                'value' => User::count(),
                'delta' => User::where('created_at', '>=', $monthStart)->count(),
                'note' => $this->countOf(User::where('is_admin', true)->count(), 'admin'),
            ],
            [
                'label' => 'Published posts', 'icon' => 'bi-newspaper', 'tone' => 'orange', 'route' => 'admin.posts.index',
                'value' => Post::published()->count(),
                'delta' => Post::published()->where('published_at', '>=', $monthStart)->count(),
                'note' => $this->countOf(Post::whereNull('published_at')->count(), 'draft'),
            ],
            [
                'label' => 'Videos', 'icon' => 'bi-play-btn', 'tone' => 'red', 'route' => 'admin.videos.index',
                'value' => Video::published()->count(),
                'delta' => Video::published()->where('created_at', '>=', $monthStart)->count(),
                'note' => Video::where('is_published', false)->count().' hidden',
            ],
            [
                'label' => 'Messages', 'icon' => 'bi-envelope', 'tone' => 'green', 'route' => 'admin.messages.index',
                'value' => ContactMessage::count(),
                'delta' => ContactMessage::where('created_at', '>=', $monthStart)->count(),
                'note' => ContactMessage::whereNull('read_at')->count().' unread',
            ],
        ];

        $activity = [
            'signups' => ['label' => 'New sign-ups', 'data' => $this->perMonth(User::where('created_at', '>=', $since)->pluck('created_at'), $since)],
            'posts' => ['label' => 'Posts published', 'data' => $this->perMonth(Post::published()->where('published_at', '>=', $since)->pluck('published_at'), $since)],
            'messages' => ['label' => 'Contact messages', 'data' => $this->perMonth(ContactMessage::where('created_at', '>=', $since)->pluck('created_at'), $since)],
        ];

        $attention = array_values(array_filter([
            $this->todo(ContactMessage::whereNull('read_at')->count(), 'unread message', 'bi-envelope-exclamation', route('admin.messages.index', ['status' => 'unread'])),
            $this->todo(Post::whereNull('published_at')->count(), 'draft post', 'bi-pencil', route('admin.posts.index', ['status' => 'draft'])),
            $this->todo(Post::where('published_at', '>', now())->count(), 'scheduled post', 'bi-calendar-event', route('admin.posts.index', ['status' => 'scheduled'])),
            $this->todo(Partner::where('is_active', false)->count(), 'hidden partner', 'bi-eye-slash', route('admin.partners.index')),
            $this->todo(Faq::where('is_active', false)->count(), 'hidden FAQ', 'bi-question-circle', route('admin.faqs.index')),
        ]));

        return view('admin.dashboard', [
            'stats' => $stats,
            'activity' => $activity,
            'attention' => $attention,
            'content' => [
                'Partners' => [Partner::active()->count(), Partner::count(), 'admin.partners.index'],
                'FAQs' => [Faq::active()->count(), Faq::count(), 'admin.faqs.index'],
                'Videos' => [Video::published()->count(), Video::count(), 'admin.videos.index'],
                'Posts' => [Post::published()->count(), Post::count(), 'admin.posts.index'],
            ],
            'recentPosts' => Post::latest()->limit(5)->get(),
            'recentUsers' => User::latest()->limit(5)->get(),
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }

    /**
     * Counts per calendar month from $since to now, e.g. ['Jul' => 3, ..., 'Dec' => 5].
     * Grouped in PHP so it works the same on SQLite and MySQL.
     *
     * @param  Collection<int, Carbon|null>  $dates
     * @return array<string, int>
     */
    private function perMonth(Collection $dates, Carbon $since): array
    {
        $counts = $dates->filter()->countBy(fn (Carbon $date) => $date->format('Y-m'));
        $months = [];

        for ($month = $since->copy(); $month->lte(now()); $month->addMonth()) {
            $months[$month->format('M Y')] = $counts[$month->format('Y-m')] ?? 0;
        }

        return $months;
    }

    private function countOf(int $count, string $noun): string
    {
        return $count.' '.str($noun)->plural($count);
    }

    private function todo(int $count, string $noun, string $icon, string $url): ?array
    {
        return $count > 0 ? ['count' => $count, 'label' => str($noun)->plural($count)->value(), 'icon' => $icon, 'url' => $url] : null;
    }
}
