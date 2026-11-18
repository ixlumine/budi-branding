<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $portfolios = require database_path('dummyportfolios.php');
        $blogs = require database_path('dummyblogs.php');

        return view('pages.home', [
            'portfolios' => $portfolios,
            'latestPosts' => array_slice($blogs, 0, 2),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function portfolio(): View
    {
        $portfolios = require database_path('dummyportfolios.php');

        return view('pages.portfolio', [
            'portfolios' => $portfolios,
        ]);
    }

    public function blog(): View
    {
        $posts = require database_path('dummyblogs.php');

        return view('pages.blog', [
            'posts' => $posts,
        ]);
    }

    public function blogDetail(string $slug): View
    {
        $posts = require database_path('dummyblogs.php');
        $post = collect($posts)->firstWhere('slug', $slug);

        if (! $post) {
            abort(404);
        }

        return view('pages.blog-detail', [
            'post' => $post,
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Pesan berhasil dikirim! Terima kasih sudah menghubungi.');
    }
}