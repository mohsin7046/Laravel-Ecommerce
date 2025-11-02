<?php

namespace App\Repositories;

use App\Models\Category;


class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface{
    protected $model;
    public function  __construct(Category $model){
        parent::__construct($model);
    }

    public function getCategoryById(int $id): Category{
        $data = $this->find($id);
        info($data);
        return $data;
    }

}