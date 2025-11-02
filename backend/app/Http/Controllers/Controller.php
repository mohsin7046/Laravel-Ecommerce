<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected AppConstants $constants;

    public function __construct(AppConstants $constants)
    {
        $this->constants = $constants;
    }

    public  function successResponse(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            $this->constants::RESPONSE_SUCCESS_KEY => true,
            $this->constants::RESPONSE_MESSAGE_KEY => $message,
            $this->constants::RESPONSE_DATA_KEY => $data,
        ], $status);
    }

    public  function errorResponse(Exception $e, int $defaultCode = 400): JsonResponse
    {

         $safeMessage = $e->getCode() === 500
            ? $this->constants::UNKNOWN_ERROR
            : $e->getMessage();

        $httpStatus = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600
            ? $e->getCode()
            : $defaultCode;

         return new JsonResponse([
            $this->constants::RESPONSE_SUCCESS_KEY => false,
            $this->constants::RESPONSE_MESSAGE_KEY => $safeMessage,
        ], $httpStatus);
    }
}
