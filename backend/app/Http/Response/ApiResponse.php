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

        $message = $e->getCode() === 500 ? "Internal Server Error" : $e->getMessage();
        
            return response()->json([
                'sucess' => false,
                'message' => $message,
            ], $e->getCode() ?: $defaultCode);
    }
}