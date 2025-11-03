<?php
namespace App\Http\Services;
use App\Constants\AppConstants;

class BaseService {
    protected AppConstants $constants;

    public function __construct(AppConstants $constants)
    {
        $this->constants = $constants;
    }

    //pagination service
    //common methods for services can be added here like above
    
    
}