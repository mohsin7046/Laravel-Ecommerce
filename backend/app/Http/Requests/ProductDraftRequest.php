<?php

namespace App\Http\Requests;

use App\Constants\AppConstants;

class ProductDraftRequest extends BaseRequest
{

     protected function prepareForValidation(): void
    {
    //    dd($this->route('id'), $this->all());
       
        if ($this->route('id')) {
            $this->merge(['id' => $this->route('id')]);
        }
    }
    
    public function rules(): array
    {
        return match ($this->route()->getName()) {

            AppConstants::ROUTE_NAME_CREATE_DRAFT => [
                AppConstants::PRODUCT_NAME   => 'required|string|max:255',
                AppConstants::CATEGORY_ID  => 'nullable|integer|exists:categories,id',
                AppConstants::MOLECULE_ID    => 'nullable|array',
                AppConstants::MOLECULE_ID.'*' => 'exists:molecules,id',
                AppConstants::ASSURED        => 'boolean',
                AppConstants::LIVE           => 'boolean',
                AppConstants::DISCONTINUTED  => 'boolean',
                AppConstants::ACTIVE         => 'boolean',
                AppConstants::IMAGES         => 'nullable|array',
                AppConstants::IMAGES.'*'     => 'string|max:255',
            ],

             AppConstants::ROUTE_NAME_UPDATE_DRAFT => [
                'id'                        => 'required|integer|exists:' . AppConstants::DRAFTS . ',id',
                AppConstants::PRODUCT_NAME   => 'nullable|string|max:255',
                AppConstants::CATEGORY_ID  => 'nullable|integer|exists:categories,id',
                 AppConstants::MOLECULE_ID    => 'nullable|array',
                AppConstants::MOLECULE_ID.'*' => 'exists:molecules,id',
                AppConstants::ASSURED        => 'boolean',
                AppConstants::LIVE           => 'boolean',
                AppConstants::DISCONTINUTED  => 'boolean',
                AppConstants::ACTIVE         => 'boolean',
                AppConstants::IMAGES         => 'nullable|array',
                AppConstants::IMAGES.'*'     => 'string|max:255',
            ],

             AppConstants::ROUTE_NAME_DELETE_DRAFT, 
             AppConstants::ROUTE_NAME_GET_DRAFT_BY_ID => [
                'id' => 'required|integer|exists:' . AppConstants::DRAFTS . ',id',
            ],

            default => [],
        };
    }
}
