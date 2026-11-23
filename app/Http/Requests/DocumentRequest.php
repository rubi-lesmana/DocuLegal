<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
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
            // Tabel Documents
            'name' => ['required', 'string', 'max:255'],
            'departement_id' => ['required', 'exists:departements,id_departement'],
            'original_document' => ['required', 'boolean'],
            'copy_document' => ['required', 'boolean'],

            // Tabel Document Histories
            'issuer' => ['nullable', 'string', 'max:50'],
            'certificate_number' => ['nullable', 'string', 'max:50'],
            'document_date' => ['nullable', 'date'],
            'validity_period' => ['nullable', 'integer'],
            'validity_unit' => ['nullable', 'in:Day,Week,Month,Year'],
            'due_date' => ['nullable', 'date'],
            'reminder' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'departement_id' => 'Departement',
            'validity_period' => 'Masa Berlaku',
            'validity_unit' => 'Satuan Masa Berlaku',
        ];

    }
}
