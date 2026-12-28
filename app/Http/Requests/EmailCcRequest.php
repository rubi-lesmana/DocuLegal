<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailCcRequest extends FormRequest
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
        // Edit: hanya status yang boleh berubah, employee tetap
        if ($this->route('email_cc')) {
            return [
                'is_active' => ['required', 'boolean'],
            ];
        }

        return [
            'employee_id' => ['required', 'exists:employees,id_employee', 'unique:email_ccs,employee_id'],
            'is_active'   => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'employee_id' => 'employee',
            'is_active'   => 'status',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.unique' => 'This employee is already in the CC list.',
        ];
    }
}
