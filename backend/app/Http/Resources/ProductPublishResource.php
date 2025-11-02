<?php

namespace App\Http\Resources;

use App\Constants\AppConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPublishResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        $routeName = $request->route()->getName();

        return match($routeName){
            
           AppConstants::ROUTE_NAME_GET_PUBLISH_BY_ID,AppConstants::ROUTE_NAME_UPDATE_PRODUCT_PUBLISH,AppConstants::ROUTE_NAME_CREATE_PRODUCT_PUBLISH => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
                AppConstants::CATEGORY_NAME  => CategoryResource::make($this->whenLoaded('category'))->category_name,
                AppConstants::ASSURED        => $this->is_assured,
                AppConstants::LIVE           => $this->is_live,
                AppConstants::DISCONTINUTED  => $this->is_discontinued,
                AppConstants::ACTIVE         => $this->is_active,
                AppConstants::IMAGES        => $this->images,
            ],

            AppConstants::ROUTE_NAME_DELETE_PRODUCT_PUBLISH => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
            ],

            default => []
        };
    }
}
