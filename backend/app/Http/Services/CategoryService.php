<?php
namespace App\Http\Services;
use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;

class CategoryService extends BaseService{
    protected $category;
    public function __construct(CategoryRepositoryInterface $category){
        $this->category = $category;
        parent::__construct(app('App\Constants\AppConstants'));
    }

    public function getCategoryById($id){
        return $this->category->getCategoryById($id);
    } 
 
}