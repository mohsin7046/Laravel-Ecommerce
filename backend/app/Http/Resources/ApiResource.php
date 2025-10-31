<?php

namespace App\Http\Resources;

use App\Models\Category;
use App\Models\Molecule;
use App\Models\ProductDraft;
use App\Models\ProductPublished;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        switch (true) {

            case $this->resource instanceof ProductDraft:

                if ($request->is('api/product-drafts') && $request->method() === 'POST') {
                    return [
                        'id'              => $this->id,
                        'product_name'    => $this->product_name,
                        'ws_code'         => $this->ws_code,
                        'category'        => optional($this->category)->category_name,
                        'combination'     => $this->combination,
                        'is_assured'      => $this->is_assured,
                        'is_live'         => $this->is_live,
                        'is_discontinued' => $this->is_discontinued,
                        'is_active'       => $this->is_active,
                        'created_by'      => optional($this->createdBy)->username,
                        'created_at'      => $this->created_at,
                    ];
                }

                if ($request->is('api/product-drafts/*') && $request->method() === 'PUT') {
                    info($request->method());
                    return [
                        'id'              => $this->id,
                        'product_name'    => $this->product_name,
                        'ws_code'         => $this->ws_code,
                        'category'        => optional($this->category)->category_name,
                        'combination'     => $this->combination,
                        'is_assured'      => $this->is_assured,
                        'is_live'         => $this->is_live,
                        'is_discontinued' => $this->is_discontinued,
                        'is_active'       => $this->is_active,
                        'updated_by'      => optional($this->updatedBy)->username,
                        'updated_at'      => $this->updated_at,
                    ];
                }

                if ($request->is('api/product-drafts/*') && $request->method() === 'GET') {
                    info($request->method());
                    return [
                        'id'              => $this->id,
                        'product_name'    => $this->product_name,
                        'ws_code'         => $this->ws_code,
                        'category'        => optional($this->category)->category_name,
                        'combination'     => $this->combination,
                        'images' => $this->images->map(function ($image) {
                            return [
                                'id' => $image->id,
                                'url' => $image->image_url,
                            ];
                        }),
                        'is_assured'      => $this->is_assured,
                        'is_live'         => $this->is_live,
                        'is_discontinued' => $this->is_discontinued,
                        'is_active'       => $this->is_active,
                        'created_by'      => optional($this->createdBy)->username,
                        'updated_by'      => optional($this->updatedBy)->username,
                        'created_at'      => $this->created_at,
                        'updated_at'      => $this->updated_at,
                    ];
                }

                if ($request->is('api/product-drafts/{id}') && $request->method() === 'DELETE') {
                    return [
                        'id'              => $this->id,
                        'product_name'    => $this->product_name,
                    ];
                }

                return [];


            case $this->resource instanceof ProductPublished:

                if ($request->is('api/product-published') && $request->method() === 'POST') {
                    return [
                        'id'                => $this->id,
                        'product_name'      => $this->product_name,
                        'product_draft_id'  => $this->product_draft_id,
                        'ws_code'           => $this->ws_code,
                        'category'        => optional($this->category)->category_name,
                        'combination'       => $this->combination,
                        'is_assured'        => $this->is_assured,
                        'is_live'           => $this->is_live,
                        'is_disconnected'   => $this->is_disconnected,
                        'is_active'         => $this->is_active,
                        'created_by'        => optional($this->createdBy)->username,
                        'created_at'        => $this->created_at,
                    ];
                }

                if ($request->is('api/product-published/*') && $request->method() === 'PUT') {
                    return [
                        'id'                => $this->id,
                        'product_name'      => $this->product_name,
                        'product_draft_id'  => $this->product_draft_id,
                        'ws_code'           => $this->ws_code,
                        'category'        => optional($this->category)->category_name,
                        'combination'       => $this->combination,
                        'is_assured'        => $this->is_assured,
                        'is_live'           => $this->is_live,
                        'is_disconnected'   => $this->is_disconnected,
                        'is_active'         => $this->is_active,
                        'updated_by'        => optional($this->updatedBy)->username,
                        'updated_at'        => $this->updated_at,
                    ];
                }

                if ($request->is('api/product-published/*') &&  $request->method() === 'GET') {
                    return [
                        'id'                => $this->id,
                        'product_name'      => $this->product_name,
                        'product_draft_id'  => $this->product_draft_id,
                        'ws_code'           => $this->ws_code,
                        'category'          => optional($this->category)->category_name,
                        'images' => optional($this->draft->images)->map(function ($image) {
                            return [
                                'id' => $image->id,
                                'url' => $image->image_url,
                            ];
                        }),
                        'combination'       => $this->combination,
                        'is_assured'        => $this->is_assured,
                        'is_live'           => $this->is_live,
                        'is_disconnected'   => $this->is_disconnected,
                        'is_active'         => $this->is_active,
                        'created_by'        => optional($this->createdBy)->username,
                        'updated_by'        => optional($this->updatedBy)->username,
                        'created_at'        => $this->created_at,
                        'updated_at'        => $this->updated_at,
                    ];
                }


                if ($request->is('api/product-published/*') && $request->method() === 'DELETE') {
                    return [
                        'id'              => $this->id,
                        'product_name'    => $this->product_name,
                    ];
                }

                return [];


            case $this->resource instanceof Molecule:

                if ($request->is('api/molecule') && $request->method('POST')) {
                    return [
                        'id'            => $this->id,
                        'molecule_name' => $this->molecule_name,
                        'is_active'     => $this->is_active,
                        'created_by'    => optional($this->createdBy)->username,
                        'created_at'    => $this->created_at,
                    ];
                }

                if ($request->is('api/molecule/*') && $request->method('PUT')) {
                    return [
                        // 'id'            => $this->id,
                        'molecule_name' => $this->molecule_name,
                        'is_active'     => $this->is_active,
                        'updated_by'    => optional($this->updatedBy)->username,
                        'updated_at'    => $this->updated_at,
                    ];
                }

                if ($request->is('api/molecule/*') && ($request->method('DELETE') || $request->method('GET'))) {
                    return [
                        'id'            => $this->id,
                        'molecule_name' => $this->molecule_name,
                        'is_active'     => $this->is_active,
                        'created_by'    => optional($this->createdBy)->username,
                        'updated_by'    => optional($this->updatedBy)->username,

                    ];
                }

                return [];


            case $this->resource instanceof Category:

                if ($request->is('api/category/*') && $request->method('GET')) {
                    return [
                        'id'           => $this->id,
                        'category_name' => $this->category_name,
                        'created_by'   => optional($this->createdBy)->username,
                        'updated_by'   => optional($this->updatedBy)->username,
                        'created_at'   => $this->created_at,
                        'updated_at'   => $this->updated_at,
                    ];
                }
                if ($request->is('api/category') && $request->method('GET')) {
                    return [
                        'id'           => $this->id,
                        'category_name' => $this->category_name,
                        'created_by'   => optional($this->createdBy)->username,
                        'updated_by'   => optional($this->updatedBy)->username,
                        'created_at'   => $this->created_at,
                        'updated_at'   => $this->updated_at,
                    ];
                }

                return [];

            default:
                return [];
        }
    }
}
