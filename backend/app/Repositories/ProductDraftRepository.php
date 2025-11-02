<?php

namespace App\Repositories;

use App\Models\ProductDraft;


class ProductDraftRepository extends BaseRepository implements ProductDraftRepositoryInterface{
    protected $model;
    public function __construct(ProductDraft $model){
        parent::__construct($model);
    }
 
    public function createDraft(array $data): ProductDraft{
        return $this->createData($data);
    }

    public function updateDraft($id,array $data): ProductDraft{
        return $this->updateData($id,$data);
    }

    public function deleteDraft($id): bool{
        $molecule = $this->find($id);
        if ($molecule) {
            return $molecule->delete();
        }
        return false;
    }

    public function getDraftById(int $id,array $relations): ProductDraft{
        return $this->find($id,$relations);
    }

}   