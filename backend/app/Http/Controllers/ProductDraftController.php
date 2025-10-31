<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\ApiResource;
use App\Http\Response\ApiResponse;
use App\Models\ProductDraft;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductDraftController extends Controller
{

    protected $draft;

    public function __construct(ProductDraft $draft)
    {
        $this->draft = $draft;
    }

    public function index()
    {
        try {
            $products = $this->draft
                ->whereNull('deleted_at')
                ->get();

            $data = ApiResource::collection($products);

            return ApiResponse::successResponse('Product drafts fetched successfully',$data);

        } catch (Exception $e) {
            
            return ApiResponse::errorResponse($e);

        }
    }


    public function store(Request $request)
    {

        try {
          $product = $this->draft->create([
            'product_name' => $request->product_name,
            'ws_code' => str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT),
            'category_id' => $request->category_id,
            'is_assured' => $request->is_assured ?? false,
            'is_live' => $request->is_live ?? false,
            'is_discontinued' => $request->is_discontinued ?? false,
            'is_active' => $request->is_active ?? false,
            'created_by_id' => auth()->id()
        ]);

        if ($request->filled('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

        if ($request->has('images') && is_array($request->images)) {
            foreach ($request->images as $index => $imageUrl) {
                $product->images()->create([
                    'image_url' => $imageUrl,
                    'position'  => $index,
                ]);
            }
        }

        $data = new ApiResource($product);

         return ApiResponse::successResponse('Successfully created Product Draft',$data);

        }  catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }


    public function show(string $id)
    {
        try {
            $product = $this->draft
                ->with(['images', 'molecules'])
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->firstOrFail();

            $data = new ApiResource($product);

            return ApiResponse::successResponse('Product draft details fetched successfully',$data);

        } catch (Exception $e) {
           return ApiResponse::errorResponse($e);
        }
    }


    public function update(Request $request, string $id)
    {
        try {

            $product = $this->draft->findOrFail($id);

            $product->update([
                'product_name'    => $request->product_name,
                'category_id'     => $request->category_id,
                'is_assured'      => $request->is_assured,
                'is_live'         => $request->is_live,
                'is_discontinued' => $request->is_discontinued,
                'is_active'       => $request->is_active,
                'updated_by_id'   => auth()->id(),
            ]);

             $product->molecules()->detach();

             if ($request->filled('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

        if ($request->has('images') && is_array($request->images)) {
             $product->images()->delete();
            foreach ($request->images as $index => $imageUrl) {
                $product->images()->create([
                    'image_url' => $imageUrl,
                    'position'  => $index,
                ]);
            }
        }

            $product->load(['category', 'molecules', 'images']);

            $data = new ApiResource($product);

             return ApiResponse::successResponse('Product Draft updated successfully',$data);

        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }


    public function destroy(string $id)
    {
        try {
            $product = $this->draft->findOrFail($id);
            $product->update(['deleted_at' => now()]);

            return ApiResponse::successResponse('Product draft deleted successfully');

        } catch (Exception $e) {
              return ApiResponse::errorResponse($e);
        }
    }
}
