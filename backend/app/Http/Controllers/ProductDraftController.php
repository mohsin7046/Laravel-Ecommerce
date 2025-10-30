<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\ApiResource;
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
    /**
     * Display a listing of the resource.
     */
    public function index() {
         try {
            $products = $this->draft
                ->whereNull('deleted_at')
                ->get();

            $data = ApiResource::collection($products);

            return response()->json([
                'message' => 'Product drafts fetched successfully',
                'data' => $data,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $product = $this->draft->create([
            'product_name' => $request->product_name,
            'ws_code' => str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT),
            'category_id' => $request->category_id,
            'is_assured' => $request->is_assured ?? false,
            'is_live' => $request->is_live ?? false,
            'is_discontinued' => $request->is_discontinued ?? false,
            'is_active' => $request->is_active ?? false,
            'created_by_id' => 1
        ]);

        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'position' => $index,
                ]);
            }
        }

        $data = new ApiResource($product);

        return response()->json([
            'message' => 'Successfully created Product Draft',
            'data' => $data,
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      try {
            $product = $this->draft
                ->with(['images', 'molecules'])
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->firstOrFail();

            $data = new ApiResource($product);

            return response()->json([
                'message' => 'Product draft details fetched successfully',
                'data' => $data,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

   
    public function edit(string $id)
    {
        //
    }

  
    public function update(Request $request, string $id)
{
    try {
          
        $product = $this->draft->findOrFail($id);

        $product->update([
            'product_name'    => $request->product_name ,
            'category_id'     => $request->category_id,
            'is_assured'      => $request->is_assured,
            'is_live'         => $request->is_live,
            'is_discontinued' => $request->is_discontinued,
            'is_active'       => $request->is_active,
            'updated_by_id'   => 1, 
        ]);

        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

   
        if ($request->hasFile('images')) {
        
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->image_url);
                $img->delete();
            }
            
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'position'  => $index,
                ]);
            }
        }

        $product->load(['category', 'molecules', 'images']);

        $data = new ApiResource($product);

        return response()->json([
            'message' => 'Product Draft updated successfully',
            'data' => $data,
        ], 200);

    } catch (Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = $this->draft->findOrFail($id);
            $product->update(['deleted_at' => now()]);

            return response()->json([
                'message' => 'Product draft deleted successfully',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
