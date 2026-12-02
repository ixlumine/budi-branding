<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ManagePortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $query = Portfolio::with('technologies');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('technologies', fn ($tq) => $tq->where('name', 'like', "%{$search}%"));
            });
        }

        match ($request->input('sort', 'latest')) {
            'oldest' => $query->orderBy('published_at', 'asc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderBy('published_at', 'desc'),
        };

        $portfolios = $query->paginate(8)->withQueryString();

        return view('manage.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $technologies = Technology::orderBy('name')->get();

        return view('manage.portfolios.form', [
            'portfolio' => new Portfolio(['published_at' => now()->format('Y-m-d')]),
            'technologies' => $technologies,
            'selectedTechIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'published_at' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['exists:technologies,id'],
            'new_technologies' => ['nullable', 'string', 'max:255'],
        ]);

        $techIds = $this->resolveTechnologyIds(
            $validated['technologies'] ?? [],
            $validated['new_technologies'] ?? null
        );

        if (empty($techIds)) {
            return back()
                ->withInput()
                ->withErrors(['technologies' => 'Pilih minimal satu teknologi atau tambahkan teknologi baru.']);
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('portfolios', 'public')
            : null;

        $portfolio = Portfolio::create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'description' => $validated['description'],
            'project_url' => $validated['project_url'] ?? null,
            'published_at' => $validated['published_at'],
            'image' => $imagePath,
        ]);

        $portfolio->technologies()->sync($techIds);

        return redirect()
            ->route('manage.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $technologies = Technology::orderBy('name')->get();
        $selectedTechIds = $portfolio->technologies()->pluck('technologies.id')->all();

        return view('manage.portfolios.form', compact('portfolio', 'technologies', 'selectedTechIds'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'published_at' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['exists:technologies,id'],
            'new_technologies' => ['nullable', 'string', 'max:255'],
        ]);

        $techIds = $this->resolveTechnologyIds(
            $validated['technologies'] ?? [],
            $validated['new_technologies'] ?? null
        );

        if (empty($techIds)) {
            return back()
                ->withInput()
                ->withErrors(['technologies' => 'Pilih minimal satu teknologi atau tambahkan teknologi baru.']);
        }

        $imagePath = $portfolio->image;
        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $imagePath = $request->file('image')->store('portfolios', 'public');
        }

        $slug = $portfolio->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $portfolio->id)
            : $portfolio->slug;

        $portfolio->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'project_url' => $validated['project_url'] ?? null,
            'published_at' => $validated['published_at'],
            'image' => $imagePath,
        ]);

        $portfolio->technologies()->sync($techIds);

        return redirect()
            ->route('manage.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('manage.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }

    private function resolveTechnologyIds(array $selectedIds, ?string $newTechInput): array
    {
        $ids = collect($selectedIds)->map(fn ($id) => (int) $id);

        if ($newTechInput) {
            $names = collect(explode(',', $newTechInput))
                ->map(fn ($name) => trim($name))
                ->filter();

            foreach ($names as $name) {
                $tech = Technology::firstOrCreate(['name' => $name]);
                $ids->push($tech->id);
            }
        }

        return $ids->unique()->values()->all();
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Portfolio::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}