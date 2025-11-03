<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\ApiResource;
use App\Http\Services\CategoryService ;

use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     protected $categories;

    public function __construct(CategoryService $category)
    {
        parent::__construct(app('App\Constants\AppConstants'));
        $this->categories= $category;
    }

    public function index(Request $request){
         try {
             $data = $this->categories->getAllCategorywithSerachFilter($request);

             return $this->successResponse(
                $this->constants::CATEGORY_FETCH_SUCCESS,
                $data,
                 $this->constants::HTTP_CREATED
            );

         }  catch (Exception $e) {
            return $this->errorResponse($e,  $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
       
    }

    
    public function show(CategoryRequest $request)
    {
        try {
 
            $id = $request->validated()['id'];

            $category = $this->categories->getCategoryById($id);

            $data = new ApiResource($category);

            return $this->successResponse(
                $this->constants::CATEGORY_FETCH_SUCCESS,
                $data,
                $this->constants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}
