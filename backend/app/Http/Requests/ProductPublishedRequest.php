<?php

namespace App\Http\Requests;

use App\Constants\AppConstants;

class ProductPublishedRequest extends BaseRequest
{

     protected function prepareForValidation(): void
    {
       
        if ($this->route('id')) {
            $this->merge(['id' => $this->route('id')]);
        }
    }
    
    public function rules(): array
    {
        return match ($this->route()->getName()) {

            AppConstants::ROUTE_NAME_CREATE_PRODUCT_PUBLISH => [
                'draft_id' => 'required|exists:product_drafts,id',
            ], 

            AppConstants::ROUTE_NAME_UPDATE_PRODUCT_PUBLISH => [
                'id'  => 'required|integer|exists:product_publisheds,id',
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

            AppConstants::ROUTE_NAME_DELETE_PRODUCT_PUBLISH, 
            AppConstants::ROUTE_NAME_GET_PUBLISH_BY_ID => [
                'id' => 'required|integer|exists:' . AppConstants::PUBLISHEDS . ',id',
            ],

            default => [],
        };
    }
}
