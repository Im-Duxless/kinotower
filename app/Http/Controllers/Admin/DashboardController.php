<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Фильмы', 'value' => Film::count(), 'route' => 'admin.films.index'],
                ['label' => 'Жанры', 'value' => Category::count(), 'route' => 'admin.categories.index'],
                ['label' => 'Пользователи', 'value' => User::count(), 'route' => 'admin.users.index'],
                ['label' => 'Отзывы на модерации', 'value' => Review::where('is_approved', false)->count(), 'route' => 'admin.reviews.index'],
            ],
            'recentFilms' => Film::with(['country', 'categories'])->withAvg('ratings', 'ball')
                ->latest()->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
