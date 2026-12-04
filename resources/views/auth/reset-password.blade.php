@extends('layouts.loja_cortinados')

@section('title', 'Redefinir Palavra-passe — Casa Cortina')

@section('content')
    <h1 class="page-title">Redefinir Palavra-passe</h1>

    <div id="registerBox">
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="form-group">
                <label for="email">Endereço de email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Nova palavra-passe</label>
                <input id="password" name="password" type="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar nova palavra-passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            @if ($errors->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="registerButtons">
                <button type="submit" class="button">Redefinir Palavra-passe</button>
            </div>
        </form>
    </div>
@endsection
