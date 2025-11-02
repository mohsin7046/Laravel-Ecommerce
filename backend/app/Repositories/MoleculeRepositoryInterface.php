<?php
namespace App\Repositories;

use App\Models\Molecule;

interface MoleculeRepositoryInterface{
    public function createMolecule(array $data):Molecule;
    public function updateMolecule(int $id,array $data):bool;
    public function deleteMolecule(int $id):Molecule;
    public function getMoleculeById(int $id):Molecule;
    public function getFreshMoleculeById(int $id):Molecule;
}