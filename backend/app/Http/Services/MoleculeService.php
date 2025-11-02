<?php
namespace App\Http\Services;

use App\Http\Resources\MoleculeResource;
use App\Repositories\MoleculeRepositoryInterface;

class MoleculeService extends BaseService{
    protected $molecule;
    public function __construct(MoleculeRepositoryInterface $molecule){
        $this->molecule = $molecule;
        parent::__construct(app('App\Constants\AppConstants'));
    }

    public function getMoleculeById($id){
        $molecule = $this->molecule->getMoleculeById($id);
        $data = new MoleculeResource($molecule);
        return $data;
    } 

    public function createMolecule(array $data){

        $molecule = $this->molecule->createMolecule($data);
         $createddata = new MoleculeResource($molecule);
         return $createddata;
    } 
    public function updateMolecule(int $id,array $data){
        $molecule = $this->getMoleculeById($id);

        $this->molecule->updateMolecule($id,$data);

        $updatedData = new MoleculeResource($molecule->fresh());

        return $updatedData;
    }
    public function deleteMolecule($id) {
        
        $data = $this->molecule->deleteMolecule($id);

        $deleteData = new MoleculeResource($data);

        return $deleteData;
    }
    

}