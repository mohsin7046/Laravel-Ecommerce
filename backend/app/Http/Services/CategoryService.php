<?php
namespace App\Http\Services;
use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;
use Exception;

class CategoryService extends BaseService{
    protected $category;
    protected $searchService;
    
    public function __construct(CategoryRepositoryInterface $category){
        $this->category = $category;
        parent::__construct(app('App\Constants\AppConstants'));
        $this->searchService = new SearchService('Category');
    }


     public function getAllCategorywithSerachFilter($request){
        try {
            $query = $request->q ?? '';
            $isActive = $request->is_active;

            $filters = [];
            
            if (!is_null($isActive)) {
                $filters[$this->constants::ACTIVE] = filter_var($isActive, FILTER_VALIDATE_BOOLEAN);
            }

            $results = $this->searchService->search($query, $filters);

            return $results;

        } catch (Exception $e) {
            throw $e;
        }
    }
    

    public function getCategoryById($id){
        return $this->category->getCategoryById($id);
    } 
 
}