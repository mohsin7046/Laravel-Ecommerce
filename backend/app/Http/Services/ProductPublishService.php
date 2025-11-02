<?php

namespace App\Http\Services;

use App\Http\Resources\ProductPublishResource;
use App\Jobs\PublishProductJob;
use App\Repositories\ProductPublishRepositoryInterface;
use Exception;

class ProductPublishService extends BaseService
{
    protected $productPublish;
    public function __construct(ProductPublishRepositoryInterface $productPublish)
    {
        $this->productPublish = $productPublish;
        parent::__construct(app('App\Constants\AppConstants'));
    }

    public function getProductPublishById($id, array $relations = [])
    {
        return $this->productPublish->getPublishById($id, $relations);
    }

    public function createProductPublish( $draftId,  $userId)
    {

        $published = $this->getDraftsByDraftId($draftId);

        if (!$published) {
            throw new Exception($this->constants::PRODUCT_ALREADY_PUBLISHED, 400);
        }

        PublishProductJob::dispatch(
            draftId: $draftId,
            created_by_id: $userId
        );

        return true;
    }

    public function updateProductPublish(int $id, $requestData)
    {
        $data = [
            'product_name'    => $requestData->product_name,
            'category_id'     => $requestData->category_id,
            'is_assured'      => $requestData->is_assured,
            'is_live'         => $requestData->is_live,
            'is_discontinued' => $requestData->is_discontinued,
            'is_active'       => $requestData->is_active,
            'updated_by_id'   => auth()->id(),
        ];

        $this->productPublish->updatePublish($id, $data);

        $product = $this->getProductPublishById($id,['category', 'molecules', 'images']);
        $product->molecules()->delete();

        if ($requestData->filled('molecules_id')) {
            $product->syncMolecules($requestData->molecules_id);
        }

        if ($requestData->has('images') && is_array($requestData->images)) {
            $product->images()->delete();
            foreach ($requestData->images as $index => $imageUrl) {
                $product->images()->create([
                    'image_url' => $imageUrl,
                    'position'  => $index,
                ]);
            }
        }

        $data = new ProductPublishResource($product);

        return $data;
    }

    public function deleteProductPublish(int $id)
    {
        $product = $this->getProductPublishById($id);
        
        if(!$product){
            throw new Exception('Publish Product not fount',400);
        }

        return $this->productPublish->deletePublish($id);
    }

    public function getDraftsByDraftId(int $id)
    {
        return $this->productPublish->getDraftsByDraftId($id);
    }
}
