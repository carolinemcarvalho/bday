<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateRequest extends FormRequest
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
            'fundo' => 'nullable|image',
            'logo' => 'nullable|image',
            'logo_posicao' => 'nullable|in:top-left,top-center,top-right,bottom-left,bottom-center,bottom-right',
            'texto_alinhamento' => 'nullable|in:left,center,right',
            'texto_posicao_vertical' => 'nullable|in:top,middle,bottom',
            'corpo' => 'required',
        ];
    }
}
