<?php

namespace App\Http\Resources;

use App\Constants\AppConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class MoleculeResource extends JsonResource
{
    
    public function toArray(Request $request): array
    {
        $routeName = $request->route()->getName();

        return match($routeName){
           AppConstants::ROUTE_NAME_GET_MOLECULE_BY_ID => [
                AppConstants::MOLECULE_NAME => $this->molecule_name,
            ],
            AppConstants::ROUTE_NAME_CREATE_MOLECULE => [
                AppConstants::MOLECULE_NAME  => $this->molecule_name,
                AppConstants::ACTIVE => $this->is_active,
            ],
            AppConstants::ROUTE_NAME_UPDATE_MOLECULE => [
                AppConstants::MOLECULE_NAME  => $this->molecule_name,
                AppConstants::ACTIVE => $this->is_active,
            ],
            AppConstants::ROUTE_NAME_DELETE_MOLECULE => [
                AppConstants::MOLECULE_NAME  => $this->molecule_name,
                AppConstants::ACTIVE => $this->is_active,
            ],
           

            default => []
        };
    }
}
