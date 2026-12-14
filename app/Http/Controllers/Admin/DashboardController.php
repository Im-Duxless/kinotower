<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                ['label' => 'Фильмы', 'value' => Film::count(), 'icon' => 'film', 'detail' => 'В каталоге'],
                ['label' => 'Пользователи', 'value' => User::count(), 'icon' => 'people', 'detail' => 'Активные аккаунты'],
                ['label' => 'Категории', 'value' => Category::count(), 'icon' => 'grid', 'detail' => 'В справочнике'],
                ['label' => 'Отзывы', 'value' => Review::where('is_approved', 0)->count(), 'icon' => 'chat', 'detail' => 'Ожидают проверки'],
            ],
            'films' => Film::with('country:id,name')->latest()->limit(5)->get(),
            'countries' => Country::count(),
            'genders' => Gender::count(),
        ]);
    }
}
