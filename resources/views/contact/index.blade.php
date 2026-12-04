@extends('layouts.loja_cortinados')

@section('title', 'Contactos — Casa Cortina')

@section('content')
    <h1 class="page-title">Contactos</h1>
    <p class="page-subtitle center-text">Precisa de aconselhamento sobre tecidos, medidas personalizadas ou instalação ao domicílio? Fale connosco.</p>

    <div class="contact-layout">
        <div class="contact-info-card">
            <h2>Showroom &amp; Atelier Casa Cortina</h2>
            <p class="contact-intro">
                Confeção própria de cortinados por medida, instalação de varões, calhas e estores em toda a Região Autónoma da Madeira.
            </p>

            <div class="contact-detail-list">
                <div class="contact-detail-item">
                    <strong>Morada</strong>
                    <span>Rua Dr. Fernão de Ornelas, nº 48<br>9050-021 Funchal, Madeira</span>
                </div>
                <div class="contact-detail-item">
                    <strong>Telefone</strong>
                    <span>+351 291 000 450</span>
                </div>
                <div class="contact-detail-item">
                    <strong>Email</strong>
                    <span>contacto@casacortina.pt</span>
                </div>
                <div class="contact-detail-item">
                    <strong>Horário de Atendimento</strong>
                    <span>Segunda a Sexta: 09h30 – 18h30<br>Sábado: 10h00 – 13h30</span>
                </div>
                <div class="contact-detail-item">
                    <strong>Serviços Especiais</strong>
                    <span>Medição gratuita ao domicílio no Funchal &middot; Orçamentos sem compromisso &middot; Confeção personalizada</span>
                </div>
            </div>
        </div>

        <div class="contact-form-card">
            <h2>Envie-nos uma Mensagem</h2>

            <form id="contactForm" method="POST" action="{{ route('contact.send') }}">
                @csrf

                <div class="form-group">
                    <label for="name">O seu Nome *</label>
                    <input id="name"
                           name="name"
                           type="text"
                           placeholder="Nome completo"
                           value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Endereço de Email *</label>
                    <input id="email"
                           name="email"
                           type="email"
                           placeholder="exemplo@email.pt"
                           value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="subject">Assunto *</label>
                    <input id="subject"
                           name="subject"
                           type="text"
                           placeholder="Ex: Pedido de orçamento para sala de estar"
                           value="{{ old('subject') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="message">Mensagem *</label>
                    <textarea id="message"
                              name="message"
                              rows="5"
                              placeholder="Indique as medidas aproximadas, tipo de tecido pretendido ou a sua dúvida..."
                              required>{{ old('message') }}</textarea>
                </div>

                @if ($errors->any())
                    <div class="form-errors">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="form-submit-row">
                    <button type="submit" class="button">Enviar Mensagem</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Destaque Aleatório --}}
    @include('partials.destaque')
@endsection
