<?php
namespace App\Http\Response;

use Exception;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function successResponse(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            'sucess' => true,
           'message' => $message,
           'data' => $data,
        ], $status);
    }

    public static function errorResponse(Exception $e, int $defaultCode = 400): JsonResponse
    {

       $safeMessage = $e->getCode() === 500 ? 'An unexpected error occurred. Please try again later.' : $e->getMessage();
        
        $httpStatus = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600
            ? $e->getCode()
            : $defaultCode;
        return new JsonResponse([
            'success' => false,
            'message' => $safeMessage,
        ], $httpStatus);
    }
}