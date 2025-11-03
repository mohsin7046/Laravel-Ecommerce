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

        return match ($routeName) {

            AppConstants::ROUTE_NAME_UPDATE_PRODUCT_PUBLISH, AppConstants::ROUTE_NAME_CREATE_PRODUCT_PUBLISH => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
                AppConstants::CATEGORY_ID  => $this->category_id,
                AppConstants::ASSURED        => $this->is_assured,
                AppConstants::LIVE           => $this->is_live,
                AppConstants::DISCONTINUTED  => $this->is_discontinued,
                AppConstants::ACTIVE         => $this->is_active,
            ],
            AppConstants::ROUTE_NAME_GET_PUBLISH_BY_ID => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
                AppConstants::CATEGORY_ID  => $this->category_id,
                AppConstants::ASSURED        => $this->is_assured,
                AppConstants::LIVE           => $this->is_live,
                AppConstants::DISCONTINUTED  => $this->is_discontinued,
                AppConstants::ACTIVE         => $this->is_active,
                AppConstants::IMAGES => $this->whenLoaded('draft', function () {
                    return $this->draft->images->map(function ($image) {
                        return [
                            'image_url' => $image->image_url,
                            'position'  => $image->position,
                        ];
                    });
                }),
            ],

            AppConstants::ROUTE_NAME_DELETE_PRODUCT_PUBLISH => [
                AppConstants::PRODUCT_NAME   => $this->product_name,
            ],

            default => []
        };
    }
}
