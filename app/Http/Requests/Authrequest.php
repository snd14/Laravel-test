<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Authrequest extends FormRequest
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
            'email'=>'required|email',
            'password'=>'required'
            //
        ];
    }
    public function message()
    {
        return [
            'email.required'=>'email est requis',
            'email.email'=>'email est mauvais',
            'password.required'=>'le mot de pass est incorrect'
            //
        ];
    }
}
