<?php

namespace App\Http\Requests\Performances;

use Illuminate\Foundation\Http\FormRequest;

class PerformancesRequest extends FormRequest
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
            'title' => 'required',
            'description' => 'required',
            'list' => 'required',
            'image' => 'required|image|max:2048'
        ];
    }
}
