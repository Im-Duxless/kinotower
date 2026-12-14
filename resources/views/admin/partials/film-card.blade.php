<article class="film-card">
    <a class="film-card-cover" href="{{ route('admin.films.show', $film) }}"
        aria-label="Открыть фильм «{{ $film->name }}»">
        @include('admin.partials.poster')
        @if ($film->ratings_avg_ball !== null)
            <span class="score"
                aria-label="Средняя оценка {{ number_format($film->ratings_avg_ball, 1, ',', '') }}">{{ number_format($film->ratings_avg_ball, 1, ',', '') }}</span>
        @endif
    </a>
    <h2 class="film-name"><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></h2>
    <p class="muted film-meta">{{ $film->year_of_issue }} · {{ $film->country?->name ?? 'Страна не указана' }}</p>
    @if ($film->categories->isNotEmpty())
        <p class="muted film-meta">{{ $film->categories->pluck('name')->implode(', ') }}</p>
    @endif
    <a class="text-link film-edit" href="{{ route('admin.films.edit', $film) }}"
        aria-label="Изменить фильм «{{ $film->name }}»">Изменить</a>
</article>
