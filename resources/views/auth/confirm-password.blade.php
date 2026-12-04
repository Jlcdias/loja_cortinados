@extends('layouts.loja_cortinados')

@section('title', 'Confirmar Palavra-passe — Casa Cortina')

@section('content')
    <h1 class="page-title">Confirmar Palavra-passe</h1>

    <div id="loginBox">
        <p class="helper-text">Esta é uma área segura. Por favor confirme a sua palavra-passe antes de continuar.</p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <input id="password" name="password" type="password" required>
            </div>

            @if ($errors->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="loginButtons">
                <button type="submit" class="button">Confirmar</button>
            </div>
        </form>
    </div>
@endsection
