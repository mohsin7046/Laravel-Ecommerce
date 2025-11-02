<?php
namespace App\Http\Services;

use App\Constants\AppConstants;
use App\Repositories\AuthRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService extends BaseService{
    protected $user;
    public function __construct(AuthRepositoryInterface $user){
        $this->user = $user;
        parent::__construct(app('App\Constants\AppConstants'));
    }

    public function registerService(array $data){

        $data[$this->constants::PASSWORD] = Hash::make($data[$this->constants::PASSWORD]);

        return $this->user->register($data);
    }

    public function loginService(array $data){
        
         $user = $this->user->findUserByEmail($data[AppConstants::EMAIL]);

        if (! $user || ! Hash::check($data[$this->constants::PASSWORD], $user->password)) {
            throw new Exception($this->constants::INVALID_CREDENTIALS);
        }
        
        $token = $user->createToken($this->constants::TOKEN_NAME)->plainTextToken;

        $data = ['token' => $token,'user' => $user];

        return $data;
    }
 
    // public function logoutService($authorizationHeader){
    //     $token = null;
        
    //     if ($authorizationHeader && str_starts_with($authorizationHeader, 'Bearer ')) {
    //         $token = substr($authorizationHeader, 7);
    //     }
        
    //     if ($token) {
    //         $accessToken = PersonalAccessToken::findToken($token);
    //         if ($accessToken) {
    //             $accessToken->delete(); 
    //         }
    //     }
    // }
    

}