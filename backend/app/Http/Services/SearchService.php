<?php

namespace App\Http\Services;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Meilisearch\Client;
use Illuminate\Support\Facades\Log;

class SearchService
{
    protected $modelName;
    public function __construct($modelName)
    {
        $this->modelName = $modelName;
    }
    public function search($query, $filters = [])
    {
        try {
    
            if (!$this->modelName || !class_exists("App\\Models\\{$this->modelName}")) {
                throw new Exception('Invalid model name');
            }
            $modelClass = "App\\Models\\{$this->modelName}";
            $indexName = (new $modelClass)->searchableAs();
            $client = new Client(env('MEILISEARCH_HOST'), env('MEILISEARCH_KEY'));
            $filterQuery = $this->buildMeiliFilter($filters);
            $response = $client->index($indexName)->search($query, [
                'filter' => $filterQuery ?: null,
            ]);
            $hits = collect($response->getHits());
           
            return $hits;
        } catch (Exception $e) {
            Log::error("SearchService Error: " . $e->getMessage());
            throw $e;
        }
    }
    protected function buildMeiliFilter($filters)
    {
        $filterQuery = [];
        foreach ($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $filterQuery[] = "{$key} = {$value}";
            }
        }
        return implode(' AND ', $filterQuery);
    }
}
