<?php

namespace App\Http\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SearchService 
{

    protected $modelName;

    public function __construct($modelName)
    {
        $this->modelName=$modelName;
    }

   public function search($query,$filters)
    {
       try {
       if (!$this->modelName || !class_exists("App\\Models\\{$this->modelName}")) {
            throw new Exception('Invalid model name');
        }
        $modelClass = "App\\Models\\{$this->modelName}"; 
        $scout = $modelClass::search($query);

        foreach ($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $scout->where($key, $value);
            }
        }

        $results = $scout->get()->map(function ($item) {
            if ($item instanceof Model) {
                return $item->toArray();
            }
            return (array) $item;
        });

        return $results;
        
       } catch (Exception $e) {
         throw $e;
       }
    }
}
