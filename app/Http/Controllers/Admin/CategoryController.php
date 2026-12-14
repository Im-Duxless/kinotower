<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::with('parent')->withCount('films')->orderBy('name')->orderBy('id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Category);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Category);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category): View
    {
        return $this->form($category);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->save($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Жанр обновлён.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category) {
            $category = Category::lockForUpdate()->findOrFail($category->id);
            $category->children()->update(['parent_id' => null]);
            $category->films()->detach();
            $category->delete();
        }, 3);

        return back()->with('success', 'Жанр удалён.');
    }

    private function form(Category $category): View
    {
        $parents = Category::orderBy('name')->get();
        if ($category->exists) {
            $parents = $parents->reject(fn (Category $parent) => $parent->is($category));
        }

        return view('admin.categories.form', compact('category', 'parents'));
    }

    private function save(Request $request, Category $category): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
        ]);

        DB::transaction(function () use ($category, $data) {
            $parents = Category::orderBy('id')->lockForUpdate()->pluck('parent_id', 'id');
            if ($category->exists) {
                abort_unless($parents->has($category->id), 404);
            }

            $parent = $data['parent_id'] ?? null;
            $visited = [];
            while ($parent !== null) {
                if ($parent == $category->id || isset($visited[$parent]) || ! $parents->has($parent)) {
                    throw ValidationException::withMessages(['parent_id' => 'Выберите действующий жанр вне этой ветки.']);
                }

                $visited[$parent] = true;
                $parent = $parents->get($parent);
            }

            $category->fill($data + ['parent_id' => null])->save();
        }, 3);
    }
}
