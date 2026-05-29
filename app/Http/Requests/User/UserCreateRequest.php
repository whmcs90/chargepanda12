<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email'     => 'required|string|email|max:255|unique:users',
            'first_name'  => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'password'  => 'required|string|min:6',
            'roles' => 'required|exists:roles,id',
            'phone_number' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{3}\)?[\s\-]?)?\d{3}[\s\-]?\d{4}$/',
            'company_name' => 'nullable|string|max:255',
            'billing_address' => 'nullable|string|max:255',
            'billing_city' => 'nullable|string|max:255',
            'billing_zip' => 'nullable|string|max:10',
            'billing_country' => 'nullable|exists:countries,id',
            'billing_state' => 'nullable|exists:states,id',
        ];
    }
}
