@extends('layouts.loja_cortinados')

@section('title', 'Recuperar Palavra-passe — Casa Cortina')

@section('content')
    <h1 class="page-title">Recuperar Palavra-passe</h1>

    <div id="loginBox">
        <p class="helper-text">Indique o seu endereço de email e enviaremos uma ligação para redefinir a sua palavra-passe.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Endereço de email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </div>

            @if ($errors->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="loginButtons">
                <a href="{{ route('login') }}"><div class="button button-secondary">Voltar</div></a>
                <button type="submit" class="button">Enviar Link</button>
            </div>
        </form>
    </div>
@endsection
