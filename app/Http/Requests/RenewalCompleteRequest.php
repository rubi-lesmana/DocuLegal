<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenewalCompleteRequest extends FormRequest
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
            'publisher_id'   => ['required', 'exists:publishers,id_publisher'],
            'certificate_no' => ['required', 'string', 'max:50'],
            'issue_date'     => ['required', 'date'],
            'expiry_date'    => ['nullable', 'date', 'after_or_equal:issue_date'],
            'completed_at'   => ['nullable', 'date'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'attachment'     => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
        ];
    }
}
