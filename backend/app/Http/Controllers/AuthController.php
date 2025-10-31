<?php

namespace App\Http\Controllers;

use App\Http\Response\ApiResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
           $data = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

         return ApiResponse::successResponse('User registered successfully',$user);
         
        } catch (ValidationException $e) {
            return ApiResponse::errorResponse($e);
        }
        catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
        
    }

    public function login(Request $request)
    {
        try {
            $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        
        $token = $user->createToken('auth_token')->plainTextToken;

        $data = ['token' => $token,'user' => $user];

         return ApiResponse::successResponse('Login successful',$data);

        } catch (ValidationException $e) {
            return ApiResponse::errorResponse($e);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
        
    }
    public function logout(Request $request)
    {

        try {
             $token = null;
        
        $authorizationHeader = $request->header('Authorization');

        if ($authorizationHeader && str_starts_with($authorizationHeader, 'Bearer ')) {
            $token = substr($authorizationHeader, 7);
        }
        
        if ($token) {
            $accessToken = PersonalAccessToken::findToken($token);
            if ($accessToken) {
                $accessToken->delete(); 
            }
        }
       
        return ApiResponse::successResponse('Logged out successfully');

        } catch (ValidationException $e) {
            return ApiResponse::errorResponse($e);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
        
       
    }
}
