<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LabelRequest extends FormRequest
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
            'category_id'  => ['required', 'exists:categories,id'],
            'product'      => ['required', 'string', 'max:255'],
            'variety'      => ['nullable', 'string', 'max:255'],
            'net_weight_g' => ['required', 'integer', 'min:1'],
            'caliber'      => ['nullable', 'string', 'max:255'],
            'origin'       => ['required', 'string', 'max:255'],
            'batch'        => ['required', 'string', 'max:255'],
            'packer'       => ['required', 'string', 'max:255'],
            'product_code' => ['required', 'string', 'max:255'],
            'barcode'      => ['required', 'digits:13'],
            'packaged_at'  => ['required', 'date'],
            'description'  => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id'  => 'categoria',
            'product'      => 'producte',
            'variety'      => 'varietat',
            'net_weight_g' => 'pes net',
            'caliber'      => 'calibre',
            'origin'       => 'origen',
            'batch'        => 'lot',
            'packer'       => 'envasador',
            'product_code' => 'codi de producte',
            'barcode'      => 'codi de barres',
            'packaged_at'  => "data d'envasat",
            'description'  => 'descripció',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El camp :attribute és obligatori.',
            'string'   => 'El camp :attribute ha de ser un text.',
            'max'      => 'El camp :attribute no pot tindre més de :max caràcters.',
            'integer'  => 'El camp :attribute ha de ser un nombre enter.',
            'min'      => 'El camp :attribute ha de ser com a mínim :min.',
            'digits'   => 'El camp :attribute ha de tindre :digits xifres.',
            'date'     => 'El camp :attribute ha de ser una data vàlida.',
            'exists'   => 'El valor triat per a :attribute no és vàlid.',
        ];
    }
}
