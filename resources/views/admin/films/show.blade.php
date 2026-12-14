@extends('layouts.admin')
@section('title', $film->name)

@section('content')
    <a class="text-link back-link" href="{{ route('admin.films.index') }}">← Все фильмы</a>

    <section class="film-detail">
        @include('admin.partials.poster')
        <div class="film-info">
            <div class="film-heading">
                <div>
                    <h1 class="heading">{{ $film->name }}</h1>
                    <p class="subheading">{{ $film->year_of_issue }} · {{ $film->country?->name }} · {{ $film->duration }}
                        мин. · {{ $film->age }}+</p>
                </div>
                @if ($film->ratings_avg_ball !== null)
                    <div class="detail-score">
                        <strong>{{ number_format($film->ratings_avg_ball, 1, ',', '') }}</strong>
                        <span>Средняя оценка</span>
                    </div>
                @endif
            </div>
            @if ($film->categories->isNotEmpty())
                <ul class="genre-list">
                    @foreach ($film->categories as $category)
                        <li><a class="badge"
                                href="{{ route('admin.films.index', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="actions film-links">
                @if (\Illuminate\Support\Str::startsWith(strtolower(trim($film->link_video ?? '')), ['http://', 'https://']))
                    <a class="btn" href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer">Открыть видео
                        →</a>
                @endif
                @if (\Illuminate\Support\Str::startsWith(strtolower(trim($film->link_kinopoisk ?? '')), ['http://', 'https://']))
                    <a class="btn secondary" href="{{ $film->link_kinopoisk }}" target="_blank"
                        rel="noopener noreferrer">Кинопоиск →</a>
                @endif
            </div>
            <div class="actions film-links">
                <a class="btn secondary" href="{{ route('admin.films.edit', $film) }}">Изменить фильм</a>
                <form method="post" action="{{ route('admin.films.destroy', $film) }}"
                    onsubmit="return confirm('Удалить фильм из каталога?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Удалить</button>
                </form>
            </div>
        </div>
    </section>

    <div class="quick-grid">
        <a class="quick"
            href="{{ route('admin.films.categories.index', $film) }}"><strong>Жанры</strong><span>{{ $film->categories->count() }}
                →</span></a>
        <a class="quick"
            href="{{ route('admin.films.reviews.index', $film) }}"><strong>Отзывы</strong><span>{{ $film->reviews_count }}
                →</span></a>
        <a class="quick"
            href="{{ route('admin.films.ratings.index', $film) }}"><strong>Оценки</strong><span>{{ $film->ratings_count }}
                →</span></a>
    </div>
@endsection
