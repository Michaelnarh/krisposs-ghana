<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::latest()
            ->with('user')
            ->paginate(10);

        return Inertia::render('Dash/News/Index', [
            'news' => $news,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Dash/News/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'is_published' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);


        $file = $request->file('featured_image');

        $path = $request->file('featured_image')->getRealPath();

        $upload = Cloudinary::uploadApi()->upload($path, [
            'folder' => 'krispos_news'
        ]);

        // Set default author if not provided
        if (empty($validated['author'])) {
            $validated['author'] = auth()->user()->name;
        }

        // Set published_at to now if not provided but is_published is true
        if ($validated['is_published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Create the news article
        $news = auth()->user()->news()->create([
            'title'=> $validated->title,
            'summary'=>$validated->summary,
            'content'=>$validated->content,
            'summary'=>$validated->summary,
            'featured_image'=>$upload['secure_url'],
            'author'=>$validated->author,
            'published_at'=>$validated->published_at,
            'is_published'=>$validated->is_published,
            'meta_title'=>$validated->meta_title,
            'meta_description'=>$validated->meta_description,
            'meta_keywords'=>$validated->meta_keywords,

        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        $news->load('user');
        
        return Inertia::render('Dash/News/Show', [
            'news' => $news,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return Inertia::render('Dash/News/Edit', [
            'news' => $news,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'is_published' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'remove_image' => 'nullable|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('featured_image')) {
        $file = $request->file('featured_image');

        $path = $request->file('featured_image')->getRealPath();

        $upload = Cloudinary::uploadApi()->upload($path, [
            'folder' => 'krispos_news'
        ]);
            $validated['featured_image'] = $upload['secure_url'];
        } elseif ($request->input('remove_image')) {
            // Remove existing image if requested
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
                $validated['featured_image'] = null;
            }
        }

        // Set published_at to now if being published for the first time
        if ($validated['is_published'] && !$news->published_at) {
            $validated['published_at'] = now();
        }

        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Delete the featured image if it exists
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article deleted successfully.');
    }
}
