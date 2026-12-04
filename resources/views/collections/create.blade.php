@extends('layouts.loja_cortinados')

@section('title', isset($colecao) ? 'Editar Coleção ' . $colecao->name . ' — Casa Cortina' : 'Criar Nova Coleção — Casa Cortina')

@section('content')
    @isset($colecao)
        <h1 class="page-title">Editar Coleção: {{ $colecao->name }}</h1>
    @else
        <h1 class="page-title">Criar Nova Coleção</h1>
    @endisset

    <div id="createCategoryBox">
        <form id="createCategoryForm"
              method="POST"
              @isset($colecao)
                  action="{{ route('collections.update', $colecao->id) }}"
              @else
                  action="{{ route('collections.store') }}"
              @endisset
              enctype="multipart/form-data">
            @csrf
            @isset($colecao)
                @method('PUT')
            @endisset

            <div class="form-group">
                <label for="name">Nome da Coleção *</label>
                <input id="name"
                       name="name"
                       type="text"
                       placeholder="Ex: Cortinados Blackout"
                       value="{{ old('name') === null && isset($colecao) ? $colecao->name : old('name') }}"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Descrição da Coleção *</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Descreva o estilo e os materiais desta coleção (mín. 10 caracteres)"
                          required>{{ old('description') === null && isset($colecao) ? $colecao->description : old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Imagem da Coleção (Cloudinary ou Upload Local — JPG, PNG, WEBP, GIF até 2 MB) *</label>
                <div class="image-upload-panel">
                    <div id="editProductImage" class="image-preview-box">
                        <img id="imagePreviewTag"
                             alt="Pré-visualização da imagem da coleção"
                             @if (old('img'))
                                 src="{{ old('img') }}"
                             @elseif (isset($colecao))
                                 src="{{ $colecao->img }}"
                             @else
                                 style="display:none;"
                             @endif>
                        <p id="previewPlaceholder"
                           @if (old('img') || isset($colecao)) style="display:none;" @endif>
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
                               value="{{ old('img') === null && isset($colecao) ? $colecao->img : old('img') }}">

                        <div class="fallback-upload">
                            <label for="img_file" class="small-label">Ou selecione um ficheiro do computador (alternativa local):</label>
                            <input type="file" id="img_file" name="img_file" accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>

                        @isset($colecao)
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

            <div class="createCategoryButtons">
                <a href="{{ route('collections.index') }}">
                    <div class="button button-secondary">Voltar</div>
                </a>
                <div class="button" onclick="submitForm('createCategoryForm')">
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
