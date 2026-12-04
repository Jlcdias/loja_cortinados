@extends('layouts.loja_cortinados')

@section('title', 'Verificar Email — Casa Cortina')

@section('content')
    <h1 class="page-title">Verificação de Email</h1>

    <div id="loginBox">
        <p class="helper-text">Obrigado pelo registo! Por favor verifique o seu endereço de email através do link enviado.</p>

        @if (session('status') === 'verification-link-sent')
            <div class="alert alert-success">Um novo link de verificação foi enviado para o seu endereço de email.</div>
        @endif

        <div class="loginButtons">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="button">Reenviar Email</button>
            </form>
        </div>
    </div>
@endsection
