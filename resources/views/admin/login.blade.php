@extends('layouts.auth')

@section('title', 'Вход')
@section('body-class', 'login-body')

@section('body')
    <main class="login-shell">
        <div class="login-main">
            <a href="{{ route('admin.login') }}" class="brand-link" aria-label="Kinotower"><x-admin.brand /></a>

            <section class="login-form" aria-labelledby="login-title">
                <h1 id="login-title">Вход в админку</h1>
                <p class="login-intro">Используйте учётную запись администратора.</p>

                <form action="{{ route('admin.login.store') }}" method="post">
                    @csrf
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" inputmode="email" value="{{ old('email') }}"
                            placeholder="admin@example.com" maxlength="255" autocomplete="username" required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p class="field-error" id="email-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Пароль</label>
                        <div class="password-field">
                            <input id="password" name="password" type="password" placeholder="Введите пароль"
                                maxlength="72" autocomplete="current-password" required
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button" class="password-toggle" data-password-toggle aria-controls="password"
                                aria-label="Показать пароль" aria-pressed="false" hidden>
                                <x-admin.icon name="eye" />
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error" id="password-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="button button-primary" type="submit">Войти <x-admin.icon name="arrow" /></button>
                </form>
            </section>
        </div>

        <aside class="login-art" aria-hidden="true">
            <div class="screen-frame">
                <div class="screen-beam"></div>
                <span class="screen-play"><x-admin.icon name="play" /></span>
            </div>
        </aside>
    </main>
@endsection
