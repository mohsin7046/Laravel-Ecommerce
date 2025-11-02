<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

use App\Http\Services\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $service)
    {
        parent::__construct(app('App\Constants\AppConstants'));
        $this->authService = $service;
    }

    public function register(AuthRequest $request)
    {
        try {
            $data = $request->validated();

            $user = $this->authService->registerService($data);

            return $this->successResponse(
                $this->constants::REGISTER_SUCCESS,
                $user,
                $this->constants::HTTP_CREATED
            );

        } catch (ValidationException $e) {
            return $this->errorResponse($e, $this->constants::HTTP_BAD_REQUEST);
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function login(AuthRequest $request)
    {
        try {

             $data = $request->validated();

            $data = $this->authService->loginService($data);

            return $this->successResponse(
                $this->constants::LOGIN_SUCCESS,
                $data,
                $this->constants::HTTP_OK
            );

        } catch (ValidationException $e) {
            return $this->errorResponse($e, $this->constants::HTTP_BAD_REQUEST);
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(AuthRequest $request)
    { 
        try {

            $request->user()->currentAccessToken()->delete();

            return $this->successResponse(
                $this->constants::LOGOUT_SUCCESS,
                null,
                $this->constants::HTTP_OK
            );

        } catch (ValidationException $e) {
            return $this->errorResponse($e, $this->constants::HTTP_BAD_REQUEST);
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
