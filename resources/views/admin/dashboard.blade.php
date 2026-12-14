@extends('layouts.admin')

@section('title', 'Обзор')

@section('body')
    <div class="dashboard-shell">
        <aside class="sidebar">
            <a class="brand-link" href="{{ route('admin.dashboard') }}" aria-label="Kinotower"><x-admin.brand /></a>

            <nav class="sidebar-nav" aria-label="Админка">
                <a href="{{ route('admin.dashboard') }}" aria-current="page"><x-admin.icon name="grid" /> Обзор</a>
                <a href="#catalog"><x-admin.icon name="film" /> Каталог</a>
                <a href="#directories"><x-admin.icon name="globe" /> Справочники</a>
            </nav>
        </aside>

        <main class="workspace-main">
            <header class="workspace-header">
                <span class="workspace-label">Панель администратора</span>
                <div class="account">
                    <span class="account-name">{{ auth('admin')->user()->name }}</span>
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="button button-secondary" type="submit"><x-admin.icon name="logout" /> Выйти</button>
                    </form>
                </div>
            </header>

            <div class="workspace-content">
                <h1>Обзор</h1>
                <dl class="metrics" aria-label="Статистика">
                    @foreach ($metrics as $metric)
                        <div class="metric">
                            <dt><span class="icon-tile"><x-admin.icon :name="$metric['icon']" /></span>{{ $metric['label'] }}</dt>
                            <dd>{{ number_format($metric['value'], 0, ',', ' ') }}</dd>
                            <dd class="metric-detail">{{ $metric['detail'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="workspace-panels">
                    <section class="panel" id="catalog" aria-labelledby="catalog-title">
                        <div class="panel-header"><h2 id="catalog-title">Последние фильмы</h2></div>
                        @if ($films->isEmpty())
                            <div class="empty">
                                <span class="icon-tile"><x-admin.icon name="film" /></span>
                                <p>Каталог пока пуст</p>
                            </div>
                        @else
                            <div class="table-scroll" tabindex="0" role="region" aria-labelledby="catalog-title">
                                <table>
                                    <thead><tr><th scope="col">Название</th><th scope="col">Страна</th><th scope="col">Год</th></tr></thead>
                                    <tbody>
                                        @foreach ($films as $film)
                                            <tr><th scope="row">{{ $film->name }}</th><td>{{ $film->country->name }}</td><td>{{ $film->year_of_issue }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>

                    <section class="panel" id="directories" aria-labelledby="directories-title">
                        <div class="panel-header"><h2 id="directories-title">Справочники</h2></div>
                        <dl class="directory-list">
                            <div>
                                <dt><span class="icon-tile"><x-admin.icon name="people" /></span>Пол</dt>
                                <dd>{{ $genders }}</dd>
                            </div>
                            <div>
                                <dt><span class="icon-tile"><x-admin.icon name="globe" /></span>Страны</dt>
                                <dd>{{ $countries }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>
            </div>
        </main>
    </div>
@endsection
