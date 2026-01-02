<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class NewsController extends Controller
{
    /**
     * Display a listing of the published news articles.
     *
     * @return \Inertia\Response
     */
    public function index()
    {
        $news = Cache::remember('news.index', now()->addHours(6), function () {
            return News::published()
                ->with('user')
                ->latest('published_at')
                ->paginate(9);
        });

        return Inertia::render('News/Index', [
            'news' => $news,
            'meta' => [
                'title' => 'Latest News & Updates',
                'description' => 'Stay informed with the latest news, announcements, and updates from our team.',
                'keywords' => 'news, updates, announcements, blog, articles',
            ]
        ]);
    }

    /**
     * Display the specified news article.
     *
     * @param  \App\Models\News  $news
     * @return \Inertia\Response
     */
    public function show(News $news)
    {
        // If the news is not published and the user is not authenticated, return 404
        if (!$news->is_published && !auth()->check()) {
            abort(404);
        }

        // If the news is not published and the user is not an admin, return 403
        if (!$news->is_published && !auth()->user()?->can('view', $news)) {
            abort(403);
        }

        // Increment the view count
        $news->increment('views');

        // Get related news (excluding the current one)
        $relatedNews = Cache::remember("news.related.{$news->id}", now()->addHours(6), function () use ($news) {
            return News::published()
                ->where('id', '!=', $news->id)
                ->where(function($query) use ($news) {
                    // Try to find related news by category or tags if you have them
                    // For now, we'll just get the latest news
                    $query->where('title', 'like', '%' . Str::words($news->title, 1, '') . '%')
                          ->orWhere('content', 'like', '%' . Str::words($news->title, 1, '') . '%');
                })
                ->inRandomOrder()
                ->limit(3)
                ->get();
        });

        // If no related news found, get the latest news
        if ($relatedNews->isEmpty()) {
            $relatedNews = Cache::remember("news.latest.{$news->id}", now()->addHours(6), function () use ($news) {
                return News::published()
                    ->where('id', '!=', $news->id)
                    ->latest('published_at')
                    ->limit(3)
                    ->get();
            });
        }

        // Prepare meta data for SEO
        $meta = [
            'title' => $news->meta_title ?: $news->title,
            'description' => $news->meta_description ?: Str::limit(strip_tags($news->content), 160),
            'keywords' => $news->meta_keywords,
            'og:image' => $news->featured_image ? asset('storage/' . $news->featured_image) : null,
            'og:type' => 'article',
            'article:published_time' => $news->published_at ? $news->published_at->toIso8601String() : null,
            'article:modified_time' => $news->updated_at->toIso8601String(),
            'article:author' => $news->author,
        ];

        return Inertia::render('News/Show', [
            'news' => $news->load('user'),
            'relatedNews' => $relatedNews,
            'meta' => $meta,
        ]);
    }
}
