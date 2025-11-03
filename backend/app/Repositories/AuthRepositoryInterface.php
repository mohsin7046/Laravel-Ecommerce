<?php
namespace App\Repositories;

use App\Models\User;

interface AuthRepositoryInterface{
    public function findUserByEmail(string $email);
    public function register(array $data);
    
}