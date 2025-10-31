<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResource;
use App\Http\Response\ApiResponse;
use App\Jobs\PublishProductJob;
use App\Models\ProductPublished;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductPublishedController extends Controller
{

    protected $published;

    public function __construct(ProductPublished $published)
    {
        $this->published = $published;
    }

    public function index()
    {
        try {
            $products = $this->published
                ->whereNull('deleted_at')
                ->get();

            $data = ApiResource::collection($products);

            return ApiResponse::successResponse('Product publish fetched successfully', $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'draft_id' => 'required|exists:product_drafts,id',
            ]);

            $draftId = $request->draft_id;

            $published = ProductPublished::where('product_draft_id', $draftId)->get();

            if (!$published) {
                return ApiResponse::errorResponse(new Exception("Product is already published"));
            }

            PublishProductJob::dispatch(draftId: $draftId, created_by_id: auth()->id());

            return ApiResponse::successResponse('Product publish job queued successfully');
        } catch (ValidationException $e) {
            return ApiResponse::errorResponse($e);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }


    public function show(string $id)
    {
        try {
            $product = $this->published
                ->with(['draft.images', 'draft.molecules'])
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->firstOrFail();

            $data = new ApiResource($product);

            return ApiResponse::successResponse('Product publish details fetched successfully', $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }

    public function update(Request $request, string $id)
    {
        try {

            $product = $this->published->findOrFail($id);
 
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

            return ApiResponse::successResponse('Product Draft updated successfully', $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }

    public function destroy(string $id)
    {
        try {
            $product = $this->published->findOrFail($id);
            $product->update(['deleted_at' => now()]);

            return ApiResponse::successResponse('Product publish deleted successfully');
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e);
        }
    }
}
