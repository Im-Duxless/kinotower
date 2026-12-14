<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        $film->load(['categories' => fn ($query) => $query->orderBy('name')]);

        return view('admin.films.categories', compact('film'));
    }

    public function create(Film $film): View
    {
        $categories = Category::whereDoesntHave('films', fn ($query) => $query->whereKey($film->id))
            ->orderBy('name')->get();

        return view('admin.films.category-form', compact('film', 'categories'));
    }

    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
        ]);

        DB::transaction(function () use ($film, $data) {
            $category = Category::lockForUpdate()->findOrFail($data['category_id']);
            $lockedFilm = Film::lockForUpdate()->findOrFail($film->id);
            $lockedFilm->categories()->syncWithoutDetaching([$category->id]);
        }, 3);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр привязан к фильму.');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр удалён у фильма.');
    }
}
