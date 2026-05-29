<?php

namespace App\Http\Requests\RegistrationField;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationFieldCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|alpha_dash|max:100|unique:registration_fields,name',
            'label'       => 'required|string|max:255',
            'type'        => 'required|in:text,email,tel,number,textarea,select,checkbox',
            'placeholder' => 'nullable|string|max:255',
            'is_required'          => 'nullable|boolean',
            'is_active'            => 'nullable|boolean',
            'show_on_registration' => 'nullable|boolean',
            'is_user_editable'     => 'nullable|boolean',
            'sort_order'           => 'nullable|integer|min:0',
        ];
    }
}
