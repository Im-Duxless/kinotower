@extends('layouts.admin')
@section('title', 'Фильмы')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="heading">Фильмы</h1>
            <p class="subheading">Найдено в каталоге {{ $films->total() }}</p>
        </div>
        <a class="btn" href="{{ route('admin.films.create') }}">＋ Добавить фильм</a>
    </div>

    <form class="filters" method="get" action="{{ route('admin.films.index') }}">
        <div class="field">
            <label for="country-filter">Страна</label>
            <select class="input" id="country-filter" name="country_id">
                <option value="">Все страны</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="category-filter">Жанр</label>
            <select class="input" id="category-filter" name="category_id">
                <option value="">Все жанры</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn secondary" type="submit">Применить</button>
        @if (request()->filled('country_id') || request()->filled('category_id'))
            <a class="text-link" href="{{ route('admin.films.index') }}">Сбросить</a>
        @endif
    </form>

    <div class="catalog">
        @forelse ($films as $film)
            @include('admin.partials.film-card')
        @empty
            <div class="empty-state">
                <h2>Фильмы не найдены</h2>
                @if (request()->filled('country_id') || request()->filled('category_id'))
                    <a class="btn secondary" href="{{ route('admin.films.index') }}">Сбросить фильтры</a>
                @else
                    <a class="btn secondary" href="{{ route('admin.films.create') }}">Добавить фильм</a>
                @endif
            </div>
        @endforelse
    </div>
    {{ $films->links('admin.partials.pagination') }}
@endsection
