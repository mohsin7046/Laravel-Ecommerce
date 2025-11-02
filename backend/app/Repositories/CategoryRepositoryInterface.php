<?php
namespace App\Repositories;

use App\Models\Category;

interface CategoryRepositoryInterface{

    public function getCategoryById(int $id):Category;
}