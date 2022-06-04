<?php

namespace App\Http\Requests\Profiles;

use Illuminate\Foundation\Http\FormRequest;

class ProfilesRequest extends FormRequest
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
            'visi' => 'required',
            'misi' => 'required',
            'moto' => 'required',
            'description' => 'required',
            'legality' => 'required|image|max:2048',
            'strukture' => 'required|image|max:2048'

        ];
    }
}
