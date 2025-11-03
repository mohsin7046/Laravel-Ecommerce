<?php

namespace App\Http\Services;

use App\Http\Resources\ProductDraftResource;
use App\Repositories\ProductDraftRepositoryInterface;
use Exception;

class ProductDraftService extends BaseService
{
    protected $productDraft;
    protected $searchService;

    public function __construct(ProductDraftRepositoryInterface $productDraft)
    {
        $this->productDraft = $productDraft;
        parent::__construct(app('App\Constants\AppConstants'));
        $this->searchService = new SearchService('ProductDraft');
    }

    public function getProductDraftById($id, array $relations = [])
    {

        return $this->productDraft->getDraftById($id, $relations);
    }

    public function createProductDraft($requestData, $createdById)
    {

        $data = [
            $this->constants::PRODUCT_NAME     => $requestData[$this->constants::PRODUCT_NAME],
            $this->constants::CATEGORY_ID      => $requestData[$this->constants::CATEGORY_ID] ?? null,
            $this->constants::ASSURED          => $requestData[$this->constants::ASSURED] ?? false,
            $this->constants::LIVE             => $requestData[$this->constants::LIVE] ?? false,
            $this->constants::DISCONTINUTED    => $requestData[$this->constants::DISCONTINUTED] ?? false,
            $this->constants::ACTIVE           => $requestData[$this->constants::ACTIVE] ?? false,
            $this->constants::CREATED_BY_ID    => $createdById,
        ];

        $createdDraft = $this->productDraft->createDraft($data);

        $wsCode = str_pad($createdDraft->id, 5, '0', STR_PAD_LEFT);

        $this->productDraft->updateDraft($createdDraft->id, [$this->constants::WS_CODE => $wsCode]);

        if (!empty($requestData[$this->constants::MOLECULE_ID])) {
            $createdDraft->syncMolecules($requestData[$this->constants::MOLECULE_ID]);
        }

        if (!empty($requestData[$this->constants::IMAGES]) && is_array($requestData[$this->constants::IMAGES])) {
            foreach ($requestData[$this->constants::IMAGES] as $index => $imageUrl) {
                $createdDraft->images()->create([
                    $this->constants::IMAGE_URL => $imageUrl,
                    $this->constants::POSITION  => $index,
                ]);
            }
        }

        $data = new ProductDraftResource($createdDraft);

        return $data;
    }

    public function updateProductDraft($requestData, $id)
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
            $this->constants::MOLECULE_NAME => $requestedData->molecules_id ?? [],
            $this->constants::IMAGES => $requestedData->images ?? []
        ];


        $this->productDraft->updateDraft($id, $data);

        $product = $this->getProductDraftById($id, ['category', 'molecules', 'images']);

        $product->molecules()->delete();

        if (!empty($requestData[$this->constants::MOLECULE_ID])) {
            $product->syncMolecules($requestData->molecules_id);
        }

        if (!empty($requestData[$this->constants::IMAGES]) && is_array($requestData[$this->constants::IMAGES])) {
            $product->images()->delete();
            foreach ($requestData[$this->constants::IMAGES] as $index => $imageUrl) {
                $product->images()->create([
                    $this->constants::IMAGE_URL => $imageUrl,
                    $this->constants::POSITION  => $index,
                ]);
            }
        }

        $data = new ProductDraftResource($product);
        return $data;
    }

    public function deleteProductDraft(int $id)
    {
        $this->getProductDraftById($id, []);
        return $this->productDraft->deleteDraft($id);
    }

    public function getAllDraftwithSerachFilter($request)
    {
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


            $data = ProductDraftResource::collection($results);

            return $data;

        } catch (Exception $e) {
            throw $e;
        }
    }
}
