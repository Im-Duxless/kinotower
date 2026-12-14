@extends('layouts.admin')
@section('title', 'Оценки')
@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">Рейтинги</div>
            <h1 class="heading">{{ $film ? 'Оценки: ' . $film->name : 'Оценки фильмов' }}</h1>
            <p class="subheading">Пользовательские оценки фильмов.</p>
        </div>
        @if ($film)
            <a class="btn secondary" href="{{ route('admin.films.show', $film) }}">← К фильму</a>
        @endif
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Оценка</th>
                    <th>Дата</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings as $rating)
                    <tr>
                        <td>
                            @if ($rating->film && !$rating->film->trashed())
                                <a class="text-link"
                                href="{{ route('admin.films.show', $rating->film) }}">{{ $rating->film->name }}</a>@else<strong>{{ $rating->film?->name ?? 'Фильм' }}</strong>
                                <span class="muted">(удалён)</span>
                            @endif
                        </td>
                        <td>{{ $rating->user?->fio ?? 'Пользователь' }} @if (!$rating->user || $rating->user->trashed())
                                <span class="muted">(удалён)</span>
                            @endif
                        </td>
                        <td><span class="badge ok">Оценка {{ $rating->ball }}</span></td>
                        <td>{{ $rating->created_at?->format('d.m.Y') ?? '—' }}</td>
                        <td>
                            <form method="post" action="{{ route('admin.ratings.destroy', $rating) }}"
                                onsubmit="return confirm('Удалить оценку?')">@csrf @method('DELETE')<button
                                    class="btn danger small">Удалить</button></form>
                        </td>
                </tr>@empty<tr>
                        <td colspan="5" class="muted">Оценок пока нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>{{ $ratings->links('admin.partials.pagination') }}
@endsection
