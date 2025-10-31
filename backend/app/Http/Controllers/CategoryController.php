<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResource;
use App\Http\Response\ApiResponse;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     protected $categories;

    public function __construct(Category $category)
    {
        $this->categories= $category;
    }
   
    public function index()
    {
        try {
            $categories = $this->categories->whereNull('deleted_at')->get();

            $data =  ApiResource::collection($categories);

            return ApiResponse::successResponse("Category list fetched successfully", $data,200);

        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }

    public function show(string $id)
    {
       try {
            $category = $this->categories->where('id', $id)->whereNull('deleted_at')->firstOrFail();

            $data = new ApiResource($category);


            info($data->toArray(request()));
            
            return ApiResponse::successResponse("Category details fetched successfully", $data,200);

        } catch (Exception $e) {

            return ApiResponse::errorResponse($e, 500);
        }
    }

}
