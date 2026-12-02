<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $portfolios = Portfolio::with('technologies')
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestPosts = Blog::with('category')
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('pages.home', [
            'portfolios' => $portfolios,
            'latestPosts' => $latestPosts,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function portfolio(Request $request): View
    {
        $query = Portfolio::with('technologies');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('technologies', function ($techQuery) use ($search) {
                      $techQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        match ($request->input('sort', 'latest')) {
            'oldest' => $query->orderBy('published_at', 'asc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderBy('published_at', 'desc'),
        };

        $portfolios = $query->paginate(6)->withQueryString();

        return view('pages.portfolio', [
            'portfolios' => $portfolios,
        ]);
    }

    public function portfolioDetail(string $slug): View
    {
        $portfolio = Portfolio::with('technologies')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.portfolio-detail', [
            'portfolio' => $portfolio,
        ]);
    }

    public function blog(Request $request): View
    {
        $query = Blog::with('category')->withCount('comments');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($catQuery) use ($search) {
                      $catQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        match ($request->input('sort', 'latest')) {
            'oldest' => $query->orderBy('published_at', 'asc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderBy('published_at', 'desc'),
        };

        $posts = $query->paginate(6)->withQueryString();

        return view('pages.blog', [
            'posts' => $posts,
        ]);
    }

    public function blogDetail(string $slug): View
    {
        $post = Blog::with([
            'category',
            'comments' => fn ($query) => $query->latest(),
        ])->where('slug', $slug)->firstOrFail();

        return view('pages.blog-detail', [
            'post' => $post,
        ]);
    }

    public function storeComment(Request $request, string $slug): RedirectResponse
    {
        $post = Blog::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $post->comments()->create($validated);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Pesan berhasil dikirim! Terima kasih sudah menghubungi.');
    }
}