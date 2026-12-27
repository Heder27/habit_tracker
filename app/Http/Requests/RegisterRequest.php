<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:255|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:60|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            // Nome
            'name.required' => 'O campo nome é obrigatório.',
            'name.max' => 'O nome não pode ultrapassar 255 caracteres.',
            'name.string' => 'O nome deve conter apenas texto.',

            // E-mail
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.unique' => 'Verifique seu e-mail para continuar o cadastro.',

            // Senha
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve conter no mínimo 6 caracteres.',
            'password.max' => 'A senha não pode ultrapassar 60 caracteres.',
            'password.confirmed' => 'As senhas informadas não coincidem.',
        ];
    }
}
