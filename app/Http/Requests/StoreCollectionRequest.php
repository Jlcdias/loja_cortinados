<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCollectionRequest extends FormRequest
{
    /**
     * Apenas administradores podem criar novas coleções.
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:1000',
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

    public function messages(): array
    {
        return [
            'name.required' => 'O nome da coleção é obrigatório.',
            'name.min' => 'O nome da coleção deve ter pelo menos 3 caracteres.',
            'name.max' => 'O nome da coleção não pode exceder 255 caracteres.',
            'description.required' => 'A descrição da coleção é obrigatória.',
            'description.min' => 'A descrição da coleção deve ter pelo menos 10 caracteres.',
            'description.max' => 'A descrição da coleção não pode exceder 1000 caracteres.',
            'img.required_without' => 'É obrigatório carregar uma imagem para a coleção (via Cloudinary ou ficheiro local).',
            'img.regex' => 'O URL da imagem deve ser um ficheiro válido (JPG, JPEG, PNG, GIF ou WEBP) ou proveniente do Cloudinary.',
            'img.max' => 'O URL da imagem não pode exceder 500 caracteres.',
            'img_file.image' => 'O ficheiro enviado deve ser uma imagem válida.',
            'img_file.mimes' => 'A imagem deve ser do tipo: jpeg, jpg, png, gif ou webp.',
            'img_file.max' => 'A imagem não pode exceder 2 MB (2048 KB).',
        ];
    }
}
