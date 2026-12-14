<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::withCount([
            'films',
            'films as archived_films_count' => fn ($query) => $query->onlyTrashed(),
        ])->orderBy('name')->orderBy('id')->paginate(12);

        return view('admin.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:50', 'unique:countries,name']]);
        Country::create($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('countries')->ignore($country)],
        ]);
        $country->update($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна обновлена.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        $message = 'К стране привязаны фильмы. Учитываются и фильмы, скрытые из каталога.';
        if ($country->films()->withTrashed()->exists()) {
            return back()->with('error', $message);
        }

        try {
            $country->delete();
        } catch (QueryException $exception) {
            if (! $country->films()->withTrashed()->exists()) {
                throw $exception;
            }

            return back()->with('error', $message);
        }

        return back()->with('success', 'Страна удалена.');
    }
}
