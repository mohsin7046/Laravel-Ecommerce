<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductPublishedRequest;
use App\Http\Resources\ApiResource;
use App\Http\Resources\ProductPublishResource;
use App\Http\Response\ApiResponse;
use App\Http\Services\ProductPublishService;
use App\Jobs\PublishProductJob;
use App\Models\ProductPublished;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;


class ProductPublishedController extends Controller
{

    protected $published;

    public function __construct(ProductPublishService $published)
    {
        $this->published = $published;
        parent::__construct(app('App\Constants\AppConstants'));
    } 

    public function index(Request $request){
         try {
             $data = $this->published->getAllPublishwithSerachFilter($request);

             return $this->successResponse(
                $this->constants::PRODUCT_PUBLISH_FETCHED,
                $data,
                 $this->constants::HTTP_CREATED
            );

         }  catch (Exception $e) {
            return $this->errorResponse($e,  $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
       
    }


    public function store(ProductPublishedRequest $request)
    {
        try {
            
           $draftId = $request->validated()['draft_id'];
           $userId = auth()->id();

            $this->published->createProductPublish($draftId, $userId);

            return $this->successResponse(
                $this->constants::JOB_QUEUED_SUCCESS,
                null,
                $this->constants::HTTP_CREATED
            );
        } catch (ValidationException $e) {
            return $this->errorResponse($e, $this->constants::HTTP_BAD_REQUEST);
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function show(ProductPublishedRequest $request)
    {
        try {
            $id = $request->validated()['id'];

            $product = $this->published->getProductPublishById($id, ['draft.images', 'draft.molecules']);

            $data = new ProductPublishResource($product);
            
            return $this->successResponse($this->constants::PRODUCT_PUBLISH_FETCHED, $data);

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function update(ProductPublishedRequest $request)
    {
        try {
             $id = $request->validated()['id'];

            $requestData = $request->validated();

            $data = $this->published->updateProductPublish($id,$requestData);

            return $this->successResponse('Product Draft updated successfully', $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }

    public function destroy(ProductPublishedRequest $request)
    {
        try {
            $id = $request->validated()['id'];

            $data = $this->published->deleteProductPublish($id);

            return $this->successResponse(
                $this->constants::PRODUCT_PUBLISH_DELETED,
                new ProductPublishResource($data),
                $this->constants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
