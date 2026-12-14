<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $filters = validator($request->query(), [
            'country_id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'min:1'],
        ]);

        abort_if($filters->fails(), 400, 'Некорректные фильтры каталога.');

        $country = $filters->validated()['country_id'] ?? null;
        $category = $filters->validated()['category_id'] ?? null;

        $films = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->when($country, fn ($query) => $query->where('country_id', $country))
            ->when($category, fn ($query) => $query->whereHas('categories', fn ($genres) => $genres->whereKey($category)))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->appends($filters->validated());

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.films.form', ['film' => new Film, 'countries' => Country::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $film = Film::create($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен.');
    }

    public function show(Film $film): View
    {
        $film->load(['country', 'categories'])->loadCount(['reviews', 'ratings'])->loadAvg('ratings', 'ball');

        return view('admin.films.show', compact('film'));
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', ['film' => $film, 'countries' => Country::orderBy('name')->get()]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Данные фильма обновлены.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм скрыт из каталога.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'between:1,65535'],
            'year_of_issue' => ['required', 'integer', 'between:1888,2155'],
            'age' => ['required', 'integer', 'between:0,255'],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['required', 'url:http,https', 'max:255'],
        ]);
    }
}
