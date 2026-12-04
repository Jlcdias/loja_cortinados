@extends('layouts.loja_cortinados')

@section('title', 'Entrar — Casa Cortina')

@section('content')
    <h1 class="page-title">Entrar</h1>

    <div id="loginBox">
        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Endereço de email</label>
                <input id="email"
                       name="email"
                       type="email"
                       placeholder="Endereço de Email"
                       value="{{ old('email') }}"
                       required
                       autofocus>
            </div>

            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Palavra-passe"
                       required>
            </div>

            <div class="loginButtons">
                <a href="{{ route('curtains.index') }}">
                    <div class="button button-secondary">Voltar</div>
                </a>
                <a href="{{ route('register') }}">
                    <div class="button button-secondary">Registo</div>
                </a>
                <button type="submit" class="button">Entrar</button>
            </div>
        </form>

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="auth-extra-links">
            <a href="{{ route('password.request') }}">Esqueceu-se da palavra-passe?</a>
        </div>
    </div>
@endsection
