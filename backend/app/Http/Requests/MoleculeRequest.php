<?php

namespace App\Http\Requests;

use App\Constants\AppConstants;
use Illuminate\Support\Facades\App;

class MoleculeRequest extends BaseRequest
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

            AppConstants::ROUTE_NAME_CREATE_MOLECULE => [
                AppConstants::MOLECULE_NAME => 'required|string|max:255|unique:molecules,' . AppConstants::MOLECULE_NAME,
                AppConstants::ACTIVE        => 'boolean',
            ],

            AppConstants::ROUTE_NAME_UPDATE_MOLECULE => [
                'id'                      => 'required|integer|exists:molecules,id',
                AppConstants::MOLECULE_NAME => 'sometimes|required|string|max:255|unique:molecules,' . AppConstants::MOLECULE_NAME . ',' . $this->route('id'),
                AppConstants::ACTIVE        => 'boolean',
            ],

            AppConstants::ROUTE_NAME_DELETE_MOLECULE ,
            AppConstants::ROUTE_NAME_GET_MOLECULE_BY_ID => [
                'id' => 'required|integer|exists:molecules,id',
            ],

            default => [],
        };
    }
}
