<?php

namespace App\Repositories;

use App\Models\Molecule;
use Exception;

class MoleculeRepository extends BaseRepository implements MoleculeRepositoryInterface
{
    protected $model;
    public function  __construct(Molecule $model)
    {
        parent::__construct($model);
    }

    public function createMolecule(array $data): Molecule
    {
        return $this->createData($data);
    }

    public function updateMolecule(int $id,array $data): bool
    {
        $data =  $this->updateData($id,$data);
        if($data){
            return true;
        }
        return false;
    }

    public function deleteMolecule($id): Molecule
    {
        $data = $this->delete($id);
        
        return $data;
    }

    public function getMoleculeById(int $id): Molecule
    {
        return $this->find($id);
    }

    public function getFreshMoleculeById(int $id): Molecule
    {
        return $this->freshData($id);
    }
}
