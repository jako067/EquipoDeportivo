<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignupRequest extends FormRequest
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
            'username' => ['required', 'string', 'min:4', 'max:20', 'unique:users'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['email:rfc,dns', 'unique:users'],
            'password' => [
                'required',
                'confirmed',
                Password::defaults()
                    ->mixedCase()       // al menos una mínúscula y una mayúscula
                    ->numbers()         // al menos un número
                    ->symbols()         // al menos un símbolo
                    ->uncompromised()   // que la contraseña no aparezca en filtración de datos
            ],
        ];
    }


    // public function messages()
    // {
    //     return [
    //         'username.required' => __('signup.username.required'),
    //         'username.min' => __('signup.username.min'),
    //         'username.max' => __('signup.username.max'),
    //         'username.unique' => __('signup.username.unique'),
    //         'name.required' => __('signup.name.required'),
    //         'name.min' => __('signup.name.min'),
    //         'name.max' => __('signup.name.max'),
    //         'email.email' => __('signup.email.email'),
    //         'email.unique' => __('signup.email.unique'),
    //         'password.required' => __('signup.password.required'),
    //         'password.confirmed' => __('signup.password.confirmed'),
    //         'password.min' => __('signup.password.min'),
    //     ];
    // }
}
