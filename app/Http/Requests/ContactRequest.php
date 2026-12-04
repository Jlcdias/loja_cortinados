<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|min:4|max:150',
            'message' => 'required|string|min:10|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Por favor, indique o seu nome.',
            'name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'Por favor, indique o seu endereço de email.',
            'email.email' => 'O endereço de email introduzido não é válido.',
            'subject.required' => 'Por favor, indique o assunto da mensagem.',
            'subject.min' => 'O assunto deve ter pelo menos 4 caracteres.',
            'message.required' => 'Por favor, escreva a sua mensagem.',
            'message.min' => 'A mensagem deve ter pelo menos 10 caracteres.',
            'message.max' => 'A mensagem não pode exceder 2000 caracteres.',
        ];
    }
}
