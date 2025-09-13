<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'name'  => 'required|string|min:3|max:255',
      'email' => 'required|email|unique:users,email',
    ];
  }

  public function messages()
  {
    return [
      'name.required' => 'O campo nome é obrigatório.',
      'name.string'   => 'O nome deve ser uma string válida.',
      'name.min'      => 'O nome deve ter no mínimo 3 caracteres.',
      'name.max'      => 'O nome pode ter no máximo 255 caracteres.',

      'email.required' => 'O campo e-mail é obrigatório.',
      'email.email'    => 'O e-mail fornecido não é válido.',
      'email.unique'   => 'Este e-mail já está registrado. Por favor, escolha outro.',
    ];
  }
}
