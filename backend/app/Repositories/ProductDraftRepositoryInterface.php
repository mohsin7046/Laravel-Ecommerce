<?php
namespace App\Repositories;

use App\Models\ProductDraft;


interface ProductDraftRepositoryInterface{
    public function createDraft(array $data);
    public function updateDraft(int $id,array $data);
    public function deleteDraft(int $id);
    public function getDraftById(int $id,array $relations);
    
}  