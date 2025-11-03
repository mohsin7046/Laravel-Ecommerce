<?php

namespace App\Http\Services;

use App\Http\Resources\ProductPublishResource;
use App\Jobs\PublishProductJob;
use App\Repositories\ProductPublishRepositoryInterface;
use Exception;

class ProductPublishService extends BaseService
{
    protected $productPublish;
    protected $searchService;
    public function __construct(ProductPublishRepositoryInterface $productPublish)
    {
        $this->productPublish = $productPublish;
        parent::__construct(app('App\Constants\AppConstants'));
         $this->searchService = new SearchService('ProductPublished');
    }

    public function getProductPublishById($id, array $relations = [])
    {
        return $this->productPublish->getPublishById($id, $relations);
    }

    public function createProductPublish($draftId,$userId)
    {

        $published = $this->getPublishesByDraftId($draftId);

    
        if ($published) {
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
             'id'              => $id,
            $this->constants::PRODUCT_NAME     => $requestData[$this->constants::PRODUCT_NAME],
            $this->constants::CATEGORY_ID      => $requestData[$this->constants::CATEGORY_ID] ?? null,
            $this->constants::ASSURED          => $requestData[$this->constants::ASSURED] ?? false,
            $this->constants::LIVE             => $requestData[$this->constants::LIVE] ?? false,
            $this->constants::DISCONTINUTED    => $requestData[$this->constants::DISCONTINUTED] ?? false,
            $this->constants::ACTIVE           => $requestData[$this->constants::ACTIVE] ?? false,
             $this->constants::UPDATED_BY_ID => auth()->id(),
            $this->constants::MOLECULE_NAME => $requestedData[$this->constants::MOLECULE_ID] ?? [],
            $this->constants::IMAGES => $requestedData[$this->constants::IMAGES] ?? []
        ];

        $this->productPublish->updatePublish($id, $data);

        $product = $this->getProductPublishById($id,['category', 'molecules', 'images']);
        $product->molecules()->delete();

        if (!empty($requestData[$this->constants::MOLECULE_ID] )) {
            $product->syncMolecules($requestData->molecules_id);
        }

        if (empty($requestData[$this->constants::IMAGES ]) && is_array($requestData[$this->constants::IMAGES ])) {
            $product->images()->delete();
            foreach ($requestData->images as $index => $imageUrl) {
                $product->images()->create([
                    $this->constants::IMAGE_URL => $imageUrl,
                    $this->constants::POSITION  => $index,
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

    public function getPublishesByDraftId(int $id)
    {
        return $this->productPublish->getPublishByDraftId($id);
    }

    public function getAllPublishwithSerachFilter($request){
        try {
    
           $query = $request->q ?? '';
        
            $possibleFilters = [
                $this->constants::ASSURED,
                $this->constants::LIVE,
                $this->constants::DISCONTINUTED,
                $this->constants::ACTIVE,
            ];

            $filters = [];

            foreach ($possibleFilters as $filterKey) {
                if ($request->has($filterKey)) {
                    $filters[$filterKey] = filter_var($request->$filterKey, FILTER_VALIDATE_BOOLEAN);
                }
            }
            $results = $this->searchService->search($query, $filters);

            return $results;

        } catch (Exception $e) {
            throw $e;
        }
    }
}
