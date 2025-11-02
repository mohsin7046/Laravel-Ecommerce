<?php

namespace App\Http\Resources;

use App\Constants\AppConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        $routeName = $request->route()->getName();

        return match($routeName){
           AppConstants::ROUTE_NAME_GET_CATEGORY_BY_ID => [
                AppConstants::CATEGORY_NAME => $this->category_name,
            ],

            default => []
        };
    }
}
