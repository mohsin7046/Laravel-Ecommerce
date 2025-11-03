<?php

namespace App\Repositories;

use App\Models\ProductDraft;


class ProductDraftRepository extends BaseRepository implements ProductDraftRepositoryInterface{
    protected $model;
    public function __construct(ProductDraft $model){
        parent::__construct($model);
    }
 
    public function createDraft(array $data){
        return $this->createData($data);
    }

    public function updateDraft($id,array $data){
        return $this->updateData($id,$data);
    }

    public function deleteDraft($id){
        $molecule = $this->find($id);
        if ($molecule) {
            return $molecule->delete();
        }
        return false;
    }

    public function getDraftById(int $id,array $relations){
        $data = $this->find($id,$relations);
        return $data;
    }

}   