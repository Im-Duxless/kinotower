@extends('layouts.admin')
@section('title', 'Обзор')

@section('content')
    <section class="hero">
        <div class="film-strip" aria-hidden="true"></div>
        <div class="hero-content">
            <h1 class="heading">Панель управления</h1>
            <p class="subheading">Каталог, зрители и отзывы Kinotower.</p>
            <a class="btn" href="{{ route('admin.films.index') }}">Открыть каталог <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <div class="stats">
        @foreach ($stats as $stat)
            <a class="stat" href="{{ route($stat['route']) }}">
                <span class="stat-head">{{ $stat['label'] }} <span aria-hidden="true">→</span></span>
                <strong class="stat-value">{{ number_format($stat['value'], 0, ',', ' ') }}</strong>
            </a>
        @endforeach
    </div>

    <div class="section-head">
        <h2>Недавно добавленные</h2>
        <a class="text-link" href="{{ route('admin.films.index') }}">Все фильмы →</a>
    </div>
    <div class="catalog dashboard-catalog">
        @forelse ($recentFilms as $film)
            @include('admin.partials.film-card', ['film' => $film])
        @empty
            <div class="empty-state">
                <h3>Каталог пока пуст</h3>
                <a class="btn secondary" href="{{ route('admin.films.create') }}">Добавить фильм</a>
            </div>
        @endforelse
    </div>
@endsection
