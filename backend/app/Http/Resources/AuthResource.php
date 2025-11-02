<?php

namespace App\Http\Resources;

use App\Constants\AppConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        $routeName = $request->route()->getName();

        return match($routeName){
             AppConstants::ROUTE_NAME_REGISTER,AppConstants::ROUTE_NAME_LOGIN => [
                AppConstants::USERNAME => $this->username,
                AppConstants::EMAIL => $this->email,
            ],

            default => []
        };
    }

}
