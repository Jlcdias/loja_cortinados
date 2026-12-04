@extends('layouts.loja_cortinados')

@section('title', isset($cortinado) ? 'Editar ' . $cortinado->name . ' — Casa Cortina' : 'Criar Novo Artigo — Casa Cortina')

@section('content')
    @isset($cortinado)
        <h1 class="page-title">Editar Artigo: {{ $cortinado->name }}</h1>
    @else
        <h1 class="page-title">Criar Novo Cortinado / Artigo</h1>
    @endisset

    <div id="createProductBox">
        <form id="createProductForm"
              method="POST"
              @isset($cortinado)
                  action="{{ route('curtains.update', $cortinado->id) }}"
              @else
                  action="{{ route('curtains.store') }}"
              @endisset
              enctype="multipart/form-data">
            @csrf
            @isset($cortinado)
                @method('PUT')
            @endisset

            <div class="form-group">
                <label for="name">Nome do Artigo *</label>
                <input id="name"
                       name="name"
                       type="text"
                       placeholder="Ex: Cortinado Blackout Veludo Antracite"
                       value="{{ old('name') === null && isset($cortinado) ? $cortinado->name : old('name') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Descrição *</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Descreva as características, acabamento e utilização do artigo (mín. 10 caracteres)"
                          required>{{ old('description') === null && isset($cortinado) ? $cortinado->description : old('description') }}</textarea>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label for="fabric">Tecido / Material *</label>
                    <input id="fabric"
                           name="fabric"
                           type="text"
                           placeholder="Ex: 100% Linho Natural"
                           value="{{ old('fabric') === null && isset($cortinado) ? $cortinado->fabric : old('fabric') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="dimensions">Dimensões *</label>
                    <input id="dimensions"
                           name="dimensions"
                           type="text"
                           placeholder="Ex: 140 x 260 cm"
                           value="{{ old('dimensions') === null && isset($cortinado) ? $cortinado->dimensions : old('dimensions') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="color">Cor *</label>
                    <input id="color"
                           name="color"
                           type="text"
                           placeholder="Ex: Bege Areia"
                           value="{{ old('color') === null && isset($cortinado) ? $cortinado->color : old('color') }}"
                           required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="collection_id">Coleção *</label>
                    <select name="collection_id" id="collection_id" required>
                        <option value="">-- Selecione uma coleção --</option>
                        @foreach ($colecoes as $colecao)
                            <option value="{{ $colecao->id }}"
                                @if ((isset($cortinado) && old('collection_id') === null && $cortinado->collection_id == $colecao->id) || old('collection_id') == $colecao->id)
                                    selected
                                @endif>
                                {{ $colecao->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Preço (&euro;) *</label>
                    <input id="price"
                           name="price"
                           type="number"
                           step="0.01"
                           min="0.01"
                           placeholder="Ex: 64.90"
                           value="{{ old('price') === null && isset($cortinado) ? $cortinado->price : old('price') }}"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Imagem do Artigo (Cloudinary ou Upload Local — JPG, PNG, WEBP, GIF até 2 MB) *</label>
                <div class="image-upload-panel">
                    <div id="editProductImage" class="image-preview-box">
                        <img id="imagePreviewTag"
                             alt="Pré-visualização da imagem do artigo"
                             @if (old('img'))
                                 src="{{ old('img') }}"
                             @elseif (isset($cortinado))
                                 src="{{ $cortinado->img }}"
                             @else
                                 style="display:none;"
                             @endif>
                        <p id="previewPlaceholder"
                           @if (old('img') || isset($cortinado)) style="display:none;" @endif>
                            Pré-visualização da imagem
                        </p>
                    </div>

                    <div class="image-upload-controls">
                        <div class="image-upload-box">
                            <button type="button" class="button" id="uploadWidgetBtn">
                                Carregar com Cloudinary
                            </button>
                        </div>

                        <input type="hidden"
                               id="img"
                               name="img"
                               value="{{ old('img') === null && isset($cortinado) ? $cortinado->img : old('img') }}">

                        <div class="fallback-upload">
                            <label for="img_file" class="small-label">Ou selecione um ficheiro do computador (alternativa local):</label>
                            <input type="file" id="img_file" name="img_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>

                        @isset($cortinado)
                            <p class="helper-text">Carregue uma nova imagem para alterar ou deixe como está para manter a imagem atual.</p>
                        @endisset
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="createProductButtons">
                <a href="{{ route('curtains.index') }}">
                    <div class="button button-secondary">Voltar</div>
                </a>
                <div class="button" onclick="submitForm('createProductForm')">
                    Gravar
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cloudName = "{{ env('CLOUDINARY_CLOUD_NAME') }}";
    const uploadPreset = "{{ env('CLOUDINARY_UPLOAD_PRESET', 'lojacortinados_preset') }}";

    const btn = document.getElementById('uploadWidgetBtn');
    const previewImg = document.getElementById('imagePreviewTag');
    const placeholder = document.getElementById('previewPlaceholder');
    const fileInput = document.getElementById('img_file');

    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewImg.style.display = 'block';
                    if (placeholder) placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (btn) {
        btn.addEventListener('click', function () {
            if (!cloudName || cloudName === '') {
                alert('Configuração Cloudinary em falta: defina CLOUDINARY_CLOUD_NAME e CLOUDINARY_UPLOAD_PRESET no ficheiro .env (ou utilize o campo de ficheiro local abaixo).');
                return;
            }

            if (typeof cloudinary === 'undefined') {
                alert('O widget do Cloudinary não pôde ser carregado. Verifique a ligação à internet.');
                return;
            }

            const myWidget = cloudinary.createUploadWidget({
                cloudName: cloudName,
                uploadPreset: uploadPreset,
                sources: ['local', 'url'],
                multiple: false,
                maxFiles: 1,
                cropping: false,
                clientAllowedFormats: ['jpg', 'jpeg', 'png', 'gif', 'webp'],
                maxFileSize: 2097152,
                showAdvancedOptions: false
            }, function (error, result) {
                if (!error && result && result.event === 'success') {
                    document.getElementById('img').value = result.info.secure_url;
                    previewImg.src = result.info.secure_url;
                    previewImg.style.display = 'block';
                    if (placeholder) placeholder.style.display = 'none';
                } else if (error) {
                    console.error('Erro no upload Cloudinary:', error);
                    alert('Erro ao carregar imagem: ' + (error.statusText || error.message || 'Tente novamente.'));
                }
            });

            myWidget.open();
        });
    }
});
</script>
@endpush
