<?php

namespace App\Http\Requests;

use Illuminate\Auth\Access\Gate;
use Illuminate\Foundation\Http\FormRequest;

class StoreTemplateRequest extends FormRequest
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
            'de_nome' => 'required',
            'de_email' => 'required|email',
            'para' => 'required',
            'assunto' => 'required',
            'fundo' => 'required|image',
            'corpo' => 'required'
        ];
    }
}
