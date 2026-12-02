<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ManageBlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::with('category')->withCount('comments');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        match ($request->input('sort', 'latest')) {
            'oldest' => $query->orderBy('published_at', 'asc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderBy('published_at', 'desc'),
        };

        $blogs = $query->paginate(8)->withQueryString();

        return view('manage.blogs.index', compact('blogs'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('manage.blogs.form', [
            'blog' => new Blog(['published_at' => now()->format('Y-m-d')]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'published_at' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('blogs', 'public')
            : null;

        Blog::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('manage.blogs.index')
            ->with('success', 'Artikel blog berhasil ditambahkan.');
    }

    public function edit(Blog $blog): View
    {
        $categories = Category::orderBy('name')->get();

        return view('manage.blogs.form', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'published_at' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $slug = $blog->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $blog->id)
            : $blog->slug;

        $blog->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('manage.blogs.index')
            ->with('success', 'Artikel blog berhasil diperbarui.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()
            ->route('manage.blogs.index')
            ->with('success', 'Artikel blog berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}