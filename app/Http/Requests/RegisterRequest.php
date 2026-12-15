<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'     => 'nom',
            'email'    => 'correu electrònic',
            'password' => 'contrasenya',
        ];
    }

    public function messages(): array
    {
        return [
            'required'           => 'El camp :attribute és obligatori.',
            'string'             => 'El camp :attribute ha de ser un text.',
            'max'                => 'El camp :attribute no pot tindre més de :max caràcters.',
            'email.email'        => 'El correu electrònic no és vàlid.',
            'email.unique'       => 'Ja hi ha un compte amb este correu electrònic.',
            'password.min'       => 'La contrasenya ha de tindre almenys :min caràcters.',
            'password.confirmed' => 'Les dos contrasenyes no coincidixen.',
        ];
    }
}
