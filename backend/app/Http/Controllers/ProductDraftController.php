<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductDraftRequest;
use App\Http\Resources\ApiResource;
use App\Http\Resources\ProductDraftResource;
use App\Http\Services\ProductDraftService;
use Exception;
use Illuminate\Http\Request;

class ProductDraftController extends Controller
{

    protected $draft;

    public function __construct(ProductDraftService $draft)
    {
         parent::__construct(app('App\Constants\AppConstants'));
        $this->draft = $draft;
    }

    public function index(Request $request){
         try {
             $data = $this->draft->getAllDraftwithSerachFilter($request);

             return $this->successResponse(
                $this->constants::PRODUCT_DRAFT_FETCHED,
                $data,
                 $this->constants::HTTP_CREATED
            );

         }  catch (Exception $e) {
            return $this->errorResponse($e,  $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
       
    }

    public function store(ProductDraftRequest $request)
    {
        try { 

            $requestData = $request->validated();
            $createdById = auth()->id();

            $product = $this->draft->createProductDraft($requestData,$createdById);

            return $this->successResponse(
                $this->constants::PRODUCT_DRAFT_CREATED,
                $product,
                $this->constants::HTTP_CREATED
            );
        } catch (Exception $e) {
            return $this->errorResponse($e, $this->constants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function show(ProductDraftRequest $request)
    {
        try {
            $id = $request->validated()['id'];

            $product = $this->draft->getProductDraftById($id,['images', 'molecules']);
            

            $data = new ProductDraftResource($product);

            return $this->successResponse(
                $this->constants::PRODUCT_DRAFT_FETCHED,
                $data,
                $this->constants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }


    public function update(ProductDraftRequest $request)
    {
        try {

            $id = $request->validated()['id'];
            $requestedData = $request->validated();

            $data = $this->draft->updateProductDraft($requestedData,$id);

            return $this->successResponse($this->constants::PRODUCT_DRAFT_UPDATED, $data);

        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }


    public function destroy(ProductDraftRequest $request)
    {
        try {
            $id = $request->validated()['id'];

            $this->draft->deleteProductDraft($id);

            return $this->successResponse(
                $this->constants::PRODUCT_DRAFT_DELETED,
                null,
                $this->constants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }
}
