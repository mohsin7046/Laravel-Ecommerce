<?php

namespace App\Http\Resources;

use App\Constants\AppConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDraftResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        $routeName = $request->route()->getName();

        return match ($routeName) {

            AppConstants::ROUTE_NAME_UPDATE_DRAFT, AppConstants::ROUTE_NAME_CREATE_DRAFT => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
                AppConstants::CATEGORY_ID  => $this->category_id,
                AppConstants::ASSURED        => $this->is_assured,
                AppConstants::LIVE           => $this->is_live,
                AppConstants::DISCONTINUTED  => $this->is_discontinued,
                AppConstants::ACTIVE         => $this->is_active,
            ],

            AppConstants::ROUTE_NAME_GET_DRAFT_BY_ID, AppConstants::ROUTE_NAME_GET_DRAFT => [
                AppConstants::PRODUCT_NAME   => $this['product_name'],
                AppConstants::CATEGORY_ID  => $this['category_id'],
                AppConstants::ASSURED        => $this['is_assured'],
                AppConstants::LIVE           => $this['is_live'],
                AppConstants::DISCONTINUTED  => $this['is_discontinued'],
                AppConstants::ACTIVE         => $this['is_active'],
            ],



            AppConstants::ROUTE_NAME_DELETE_DRAFT => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
            ],

            default => []
        };
    }
}
