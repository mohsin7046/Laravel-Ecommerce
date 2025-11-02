<?php
namespace App\Repositories;

use App\Models\User;

interface AuthRepositoryInterface{
    public function findUserByEmail(string $email):User;
    public function register(array $data):User;
    
}