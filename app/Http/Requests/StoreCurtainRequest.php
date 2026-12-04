<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCurtainRequest extends FormRequest
{
    /**
     * Apenas utilizadores autenticados com perfil de administrador podem criar cortinados.
     */
    public function authorize(): bool
    {
        if (Auth::user() === null) {
            return false;
        }

        if (! Auth::user()->isAdmin) {
            return false;
        }

        return true;
    }

    /**
     * Regras de validação (inclui campos obrigatórios com mínimo de caracteres,
     * valores numéricos e validação de tipo/tamanho de imagem).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:2000',
            'fabric' => 'required|string|min:3|max:100',
            'dimensions' => 'required|string|min:3|max:100',
            'color' => 'required|string|min:2|max:60',
            'collection_id' => 'required|exists:collections,id',
            'price' => 'required|numeric|min:0.01|max:99999.99',
            'img' => [
                'required_without:img_file',
                'nullable',
                'string',
                'max:500',
                'regex:/^(https?:\/\/.+\.(jpg|jpeg|png|gif|webp)(\?.*)?$|https?:\/\/res\.cloudinary\.com\/.+|\/img\/.+\.(jpg|jpeg|png|gif|webp|svg)|\/storage\/.+\.(jpg|jpeg|png|gif|webp))$/i',
            ],
            'img_file' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ];
    }

    /**
     * Mensagens de erro personalizadas em português.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do cortinado/artigo é obrigatório.',
            'name.min' => 'O nome do artigo deve ter pelo menos 3 caracteres.',
            'name.max' => 'O nome do artigo não pode exceder 255 caracteres.',
            'description.required' => 'A descrição do artigo é obrigatória.',
            'description.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'description.max' => 'A descrição não pode exceder 2000 caracteres.',
            'fabric.required' => 'O campo Tecido/Material é obrigatório.',
            'fabric.min' => 'O tecido/material deve ter pelo menos 3 caracteres.',
            'fabric.max' => 'O tecido/material não pode exceder 100 caracteres.',
            'dimensions.required' => 'As dimensões são obrigatórias.',
            'dimensions.min' => 'As dimensões devem ter pelo menos 3 caracteres.',
            'dimensions.max' => 'As dimensões não podem exceder 100 caracteres.',
            'color.required' => 'A cor do artigo é obrigatória.',
            'color.min' => 'A cor deve ter pelo menos 2 caracteres.',
            'color.max' => 'A cor não pode exceder 60 caracteres.',
            'collection_id.required' => 'A coleção é obrigatória.',
            'collection_id.exists' => 'A coleção selecionada não é válida.',
            'price.required' => 'O preço do artigo é obrigatório.',
            'price.numeric' => 'O preço deve ser um valor numérico válido.',
            'price.min' => 'O preço deve ser superior a 0,00 €.',
            'price.max' => 'O preço não pode exceder 99 999,99 €.',
            'img.required_without' => 'É obrigatório carregar uma imagem (via Cloudinary ou ficheiro local).',
            'img.regex' => 'O URL da imagem deve ser um ficheiro válido (JPG, JPEG, PNG, GIF ou WEBP) ou proveniente do Cloudinary.',
            'img.max' => 'O URL da imagem não pode exceder 500 caracteres.',
            'img_file.image' => 'O ficheiro enviado deve ser uma imagem válida.',
            'img_file.mimes' => 'A imagem deve ser do tipo: jpeg, jpg, png, gif ou webp.',
            'img_file.max' => 'A imagem não pode exceder 2 MB (2048 KB).',
        ];
    }
}
