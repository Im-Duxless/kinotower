@extends('layouts.admin')
@section('title', 'Добавить жанр фильму')
@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">{{ $film->name }} / Жанры</div>
            <h1 class="heading">Добавить жанр</h1>
            <p class="subheading">Выберите жанр для этого фильма.</p>
        </div><a class="btn secondary" href="{{ route('admin.films.categories.index', $film) }}">← К жанрам</a>
    </div>
    @if ($categories->isEmpty())
        <div class="empty-state">
            <h2>Нет доступных жанров</h2><a class="btn secondary" href="{{ route('admin.categories.index') }}">Открыть
                справочник жанров</a>
        </div>
    @else
        <form class="form-card" method="post" action="{{ route('admin.films.categories.store', $film) }}">@csrf<div
                class="field"><label for="category_id">Жанр</label><select class="input" name="category_id"
                    id="category_id" required>
                    <option value="">Выберите жанр</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select></div>
            <div class="actions" style="margin-top:20px"><button class="btn" @disabled($categories->isEmpty())>Привязать
                    жанр</button></div>
        </form>
    @endif
@endsection
