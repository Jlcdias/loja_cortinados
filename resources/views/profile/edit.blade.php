@extends('layouts.loja_cortinados')

@section('title', 'O Meu Perfil — Casa Cortina')

@section('content')
    <h1 class="page-title">O Meu Perfil</h1>

    <div id="createProductBox">
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">Dados do perfil atualizados com sucesso!</div>
        @endif
        @if (session('status') === 'password-updated')
            <div class="alert alert-success">Palavra-passe atualizada com sucesso!</div>
        @endif

        <h2 class="section-subtitle">Informações da Conta</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name">Nome</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Endereço de email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-submit-row">
                <button type="submit" class="button">Guardar Alterações</button>
            </div>
        </form>

        <hr class="divider">

        <h2 class="section-subtitle">Alterar Palavra-passe</h2>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Palavra-passe Atual</label>
                <input id="current_password" name="current_password" type="password" required>
            </div>

            <div class="form-group">
                <label for="password">Nova Palavra-passe</label>
                <input id="password" name="password" type="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Nova Palavra-passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            @if ($errors->any() || $errors->updatePassword->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                    @foreach ($errors->updatePassword->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="createProductButtons">
                <a href="{{ route('dashboard') }}"><div class="button button-secondary">Voltar ao Painel</div></a>
                <button type="submit" class="button">Atualizar Palavra-passe</button>
            </div>
        </form>
    </div>
@endsection
