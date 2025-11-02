<?php
namespace App\Repositories;

use App\Models\ProductDraft;


interface ProductDraftRepositoryInterface{
    public function createDraft(array $data):ProductDraft;
    public function updateDraft(int $id,array $data):ProductDraft;
    public function deleteDraft(int $id):bool;
    public function getDraftById(int $id,array $relations):ProductDraft;
    
}  