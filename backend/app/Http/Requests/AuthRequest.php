<?php

namespace App\Http\Requests;

use App\Constants\AppConstants;

class AuthRequest extends BaseRequest
{

    // public function authorize(): bool
    // {
    //     $routeName = $this->route()->getName();

    //     switch ($routeName) {
    //         case 'register':
    //         case 'login':
            
    //             return true;

    //         case 'logout':
            
    //             return auth()->check();

    //         default:
              
    //             return false;
    //     }
    // }


    
    public function rules(): array 
    {
        $routeName = $this->route()->getName();

        return match($routeName){
             AppConstants::ROUTE_NAME_REGISTER=>
                 [
                    AppConstants::USERNAME => 'required|string|max:255',
                    AppConstants::EMAIL    => 'required|email|unique:users,email',
                    AppConstants::PASSWORD => 'required|min:6',
                 ],

            AppConstants::ROUTE_NAME_LOGIN=>
                 [
                    AppConstants::EMAIL    => 'required|email',
                    AppConstants::PASSWORD => 'required',
                 ],

             AppConstants::ROUTE_NAME_LOGOUT=> [],

            default=> []
        };
        
    }
}
