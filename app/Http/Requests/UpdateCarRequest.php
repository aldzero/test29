<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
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
            'mileage' => 'required',
            'brand_id' => 'required|integer|exists:car_brands,id',
            'model_id' => 'required|integer|exists:car_models,id',
            'year' => 'required',
            'color' => 'required',
        ];
    }

    public function messages(): array
    {
        return [

        ];
    }
}
