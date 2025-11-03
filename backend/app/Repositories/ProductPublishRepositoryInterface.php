<?php
namespace App\Repositories;

use App\Models\ProductPublished;

interface ProductPublishRepositoryInterface{
    public function createPublish(array $data);
    public function updatePublish(int $id,array $data);
    public function deletePublish(int $id);
    public function getPublishById(int $id,array $relations);

    public function getPublishByDraftId(int $draftId);
    
}