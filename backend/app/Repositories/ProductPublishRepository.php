<?php

namespace App\Repositories;

use App\Models\ProductPublished;


class ProductPublishRepository extends BaseRepository implements ProductPublishRepositoryInterface{
    protected $model;
    public function __construct( ProductPublished $model){
        parent::__construct($model);
    }

    public function createPublish(array $data): ProductPublished{
        return $this->createData($data);
    }

    public function updatePublish(int $id,array $data): bool{
        $data =  $this->updateData($id,$data);
        if($data){
            return true;
        }
        return false;
    }

    public function deletePublish($id): ProductPublished{
        return $this->delete($id);
    }

    public function getPublishById(int $id,$relations): ProductPublished{
        $data = $this->find($id,$relations);
        return $data;
    }

    public function getPublishByDraftId(int $draftId): ?ProductPublished{
        return $this->model->where('product_draft_id',$draftId)->whereNull('deleted_at')->first();
    }

}