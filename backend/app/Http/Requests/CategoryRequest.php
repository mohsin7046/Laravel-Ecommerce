<?php

namespace App\Http\Requests;

use App\Constants\AppConstants;

class CategoryRequest extends BaseRequest
{

    protected function prepareForValidation(): void
    {
       
        if ($this->route('id')) {
            $this->merge(['id' => $this->route('id')]);
        }
    }
    
    public function rules(): array
    {
        $routeName = $this->route()->getName();

        return match ($routeName) {
            AppConstants::ROUTE_NAME_GET_CATEGORY_BY_ID => [
                'id' => 'required|integer|exists:categories,id',
            ],
            
            default => [],
        };
    }  
}
