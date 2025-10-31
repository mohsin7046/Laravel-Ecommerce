<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        switch (true) {

            case $this->is('api/product-drafts'):

                switch ($this->method()) {
                    case 'POST':
                        info("In Product Draft Create");
                        return [
                            'product_name'    => 'required|string|max:255',
                            'category_id'     => 'nullable|integer|exists:categories,id',
                            'molecules_id'    => 'nullable|array',
                            'molecules_id.*'  => 'exists:molecules,id',
                            'is_assured'      => 'boolean',
                            'is_live'         => 'boolean',
                            'is_discontinued' => 'boolean',
                            'is_active'       => 'boolean',
                            'images'          => 'nullable|array',
                            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                        ];

                    case 'GET':
                        info("In Product Draft List");
                        return [
                            'search'    => 'nullable|string|max:255',
                            'category'  => 'nullable|integer|exists:categories,id',
                            'is_active' => 'nullable|boolean',
                        ];

                    default:
                        return [];
                }

            case $this->is('api/product-drafts/*'):

                switch ($this->method()) {
                    case 'PUT':
                        return [
                            'product_name'    => 'nullable|string|max:255',
                            'category_id'     => 'nullable|integer|exists:categories,id',
                            'molecules_id'    => 'nullable|array',
                            'molecules_id.*'  => 'exists:molecules,id',
                            'is_assured'      => 'boolean',
                            'is_live'         => 'boolean',
                            'is_discontinued' => 'boolean',
                            'is_active'       => 'boolean',
                            'images'          => 'nullable|array',
                            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                        ];

                    case 'DELETE':
                        return [
                            'id' => 'required|integer|exists:product_draft,id',
                        ];

                    case 'GET':
                        return [
                            'id' => 'required|integer|exists:product_draft,id',
                        ];

                    default:
                        return [];
                }

            case $this->is('api/product-published'):
                switch ($this->method()) {
                    case 'POST':
                        return [
                            'product_name'    => 'required|string|max:255',
                            'category_id'     => 'nullable|integer|exists:categories,id',
                            'ws_code'          => 'required|string|size:5|unique:product_publish,ws_code',
                            'molecules_id'    => 'nullable|array',
                            'molecules_id.*'  => 'exists:molecules,id',
                            'is_assured'      => 'boolean',
                            'is_live'         => 'boolean',
                            'is_discontinued' => 'boolean',
                            'is_active'       => 'boolean',
                            'images'          => 'nullable|array',
                            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                        ];

                    default:
                        return [];
                }

            case $this->is('api/product-published/*'):
                switch ($this->method()) {
                    case 'PUT':
                        return [
                            'product_name'    => 'nullable|string|max:255',
                            'category_id'     => 'nullable|integer|exists:categories,id',
                            'molecules_id'    => 'nullable|array',
                            'molecules_id.*'  => 'exists:molecules,id',
                            'is_assured'      => 'boolean',
                            'is_live'         => 'boolean',
                            'is_discontinued' => 'boolean',
                            'is_active'       => 'boolean',
                            'images'          => 'nullable|array',
                            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                        ];

                    case 'DELETE':
                    case 'GET':
                        return [
                            'id' => 'required|integer|exists:product_publish,id',
                        ];

                    default:
                        return [];
                }

          
            case $this->is('api/category/*'):
                switch ($this->method()) { 
                    
                    case 'GET':
                        return [
                            'id' => 'required|integer|exists:categories,id',
                        ];

                    default:
                        return [];
                }


            case $this->is('api/molecule'):
               
                switch ($this->method()) {
                    case 'POST':
                        
                        return [
                            'molecule_name' => 'required|string|max:255|unique:molecules,molecule_name',
                            'is_active'     => 'boolean',
                        ];
                        
                    default:
                        return [];
                }

            case $this->is('api/molecule/*'):
                switch ($this->route('id')) {
                    case 'PUT':
                        
                        return [
                            'molecule_name' => 'sometimes|required|string|max:255|unique:molecules,molecule_name, ' . $this->route('id'),
                            'is_active'     => 'boolean',
                        ];

                    case 'DELETE':
                    case 'GET':
                        return [
                            'id' => 'required|integer|exists:molecules,id',
                        ];

                    default:
                        return [];
                }

            default:
                return [];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
