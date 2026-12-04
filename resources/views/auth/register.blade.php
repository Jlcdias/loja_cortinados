@extends('layouts.loja_cortinados')

@section('title', 'Registo — Casa Cortina')

@section('content')
    <h1 class="page-title">Criar Conta</h1>

    <div id="registerBox">
        <form id="registerForm" method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nome</label>
                <input id="name"
                       name="name"
                       type="text"
                       placeholder="O seu nome"
                       value="{{ old('name') }}"
                       required
                       autofocus>
            </div>

            <div class="form-group">
                <label for="email">Endereço de email</label>
                <input id="email"
                       name="email"
                       type="email"
                       placeholder="Endereço de Email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Mínimo 8 caracteres"
                       required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar palavra-passe</label>
                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       placeholder="Confirmar palavra-passe"
                       required>
            </div>

            <div class="registerButtons">
                <a href="{{ route('curtains.index') }}">
                    <div class="button button-secondary">Voltar</div>
                </a>
                <a href="{{ route('login') }}">
                    <div class="button button-secondary">Entrar</div>
                </a>
                <button type="submit" class="button">Registar</button>
            </div>
        </form>

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    </div>
@endsection
