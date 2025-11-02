<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository extends BaseRepository implements AuthRepositoryInterface{
    protected $model;

    public function __construct( User $model){
        parent::__construct($model);
    }

    public function findUserByEmail(string $email): User{
        return $this->findByEmail( $email);
    }

    public function register(array $data): User{
        return $this->createData($data);
    }

}