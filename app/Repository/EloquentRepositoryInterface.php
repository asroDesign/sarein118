<?php
namespace App\Repository;


use Illuminate\Database\Eloquent\Model;

/**
 * Interface EloquentRepositoryInterface
 * @package App\Repositories
 */
interface EloquentRepositoryInterface
{

    /**
     * @param array $attributes
     * @return Model
     */
    public function getAll($attributes);
    /**
     * @param array $attributes
     * @return Model
     */
    public function create(array $attributes): Model;

    /**
     * @param $id
     * @return Model
     */
    public function getOne($id): ?Model;
    /**
     * @param $id
     * @param array $attributes
     * @return bool
     */
    public function update(array $attributes ,int $id): ?bool;

    /**
     * @param $id
     * @return bool
     */
    public function delete(int $id): ?bool;

    public function restore($id);
}
