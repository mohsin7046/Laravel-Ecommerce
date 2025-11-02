<?php

namespace App\Repositories;

use App\Constants\AppConstants;
use Exception;
use Illuminate\Database\Eloquent\Model;

class BaseRepository
{

    protected $model;
    public function __construct($model)
    {
        $this->model = $model;
    }

    public function all($columns = array('*'), $relations = array())
    {
        return $this->model->with($relations)->get($columns);
    }

    public function find($id, $relations = [], $columns = ['*'])
    {
        return $this->model->with($relations)->find($id, $columns);
    }

    public function freshData($id)
    {
        $record = $this->model->find($id);

        if (!$record) {
            throw new Exception("No query results for model [" . get_class($this->model) . "] {$id}");
        }

        return $record->fresh();
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function createData(array $data)
    {
        return $this->model->create($data);
    }

    public function updateData($id, array $data)
    {
        $record = $this->find($id);

        $record->update($data);

        return $record->fresh();
    }

    public function delete($id)
    {
        $record = $this->find($id);
        $record->delete();
        return $record;
    }
}
