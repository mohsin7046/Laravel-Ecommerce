<?php
namespace App\Repositories;

use App\Models\ProductPublished;

interface ProductPublishRepositoryInterface{
    public function createPublish(array $data):ProductPublished;
    public function updatePublish(int $id,array $data):bool;
    public function deletePublish(int $id):ProductPublished;
    public function getPublishById(int $id,array $relations):ProductPublished;

    public function getDraftsByDraftId(int $draftId): ?ProductPublished;
    
}