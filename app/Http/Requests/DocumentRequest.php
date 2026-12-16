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
            'name'              => ['required', 'string', 'max:255'],
            'departement_id'    => ['required', 'exists:departements,id_departement'],
            'original_document' => ['required', 'boolean'],
            'copy_document'     => ['required', 'boolean'],
            'publisher_id'      => ['required', 'exists:publishers,id_publisher'],
            'certificate_no'    => ['required', 'string', 'max:50'],
            'issue_date'        => ['required', 'date'],
            'expiry_date'       => ['nullable', 'date', 'after_or_equal:issue_date'],
            'attachment'        => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
            'remove_attachments'   => ['nullable', 'array'],
            'remove_attachments.*' => ['string'],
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
