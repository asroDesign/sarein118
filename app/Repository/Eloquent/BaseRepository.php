<?php

namespace App\Repository\Eloquent;

use App\Repository\EloquentRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BaseRepository implements EloquentRepositoryInterface
{
    /**
     * @var Model
     */
    protected $model;

    /**
     * BaseRepository constructor.
     *
     * @param Model $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll($attributes)
    {
        $string='?';
        $attributes['orderBy']=$attributes['orderBy'] ?? 'id';
        if (array_key_exists('relation',$attributes))
        {
            $dataList=$this->model->with($attributes['relation'])->orderBy($attributes['orderBy'],'DESC');
        }
        else{
            $dataList=$this->model->orderBy($attributes['orderBy'],'DESC');
        }
        if(inTrashed($attributes))
        {
            $dataList=$dataList->onlyTrashed();
            $string=create_paginate_url($string,'trashed=true');
        }
        if(array_key_exists('where',$attributes) && !empty($attributes['value']))
        {
            $dataList=$dataList->where($attributes['where'],$attributes['value']);
        }
        if(array_key_exists('string',$attributes) && !empty($attributes['string']))
        {
            $dataList=$dataList->where($attributes['key'][0],'like','%'.$attributes['string'].'%');
            if (sizeof($attributes['key'])>1)
            {
                foreach ($attributes['key'] as $key=>$v)
                {
                    $dataList=$dataList->orWhere($v,'like','%'.$attributes['string'].'%');
                }
            }
            $string=create_paginate_url($string,'string='.$attributes['string']);
        }
        if (array_key_exists('relation_key',$attributes) && array_key_exists('relation_string',$attributes) && !empty($attributes['relation_string']))
        {
            $dataList=$dataList->orWhereHas($attributes['relation_select'],function ($query) use($attributes){
                $query->where($attributes['relation_key'],'like','%'.$attributes['relation_string'].'%');
            });
        }
        if (array_key_exists('date',$attributes) && !empty($attributes['date']))
        {

            $dataList=$dataList->whereBetween($attributes['date_key'],$attributes['date']);
        }
        $dataList=$dataList->paginate();
        $paginatedLinks = paginationLinks($dataList);
        if (array_key_exists('append',$attributes))
        {
            $dataList->each(function ($reply) use($attributes){
                $reply->append($attributes['append']);
            });
        }

        $dataList->withPath($string);
        return [
            'paginatedLinks' => $paginatedLinks,
            'dataList'       => $dataList
        ];
    }

    /**
     * @param array $attributes
     *
     * @return Model
     */
    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

    /**
     * @param $id
     * @return Model
     */
    public function getOne($id): ?Model
    {
        return $this->model->find($id);
    }
    /**
     * @param $id
     * @param array $attributes
     * @return bool
     */
    public function update(array $attributes, int $id): ?bool
    {
        return $this->model->findOrFail($id)->update($attributes);
    }
    /**
     * @param $id
     * @return bool
     */
    public function delete(int $id): ?bool
    {
        $row=$this->model::withTrashed()->findOrFail($id);
        if($row->deleted_at==null){
            return $row->delete();
        }
        else{
            $storage=Storage::disk('public');
            if ($row->image_url) {
                $storage->delete([$row->image_url, 'thumbnails/'.$row->image_url]);
            }
            return $row->forceDelete();
        }
    }
    /**
     * @param $id
     * @return bool
     */
    public function restore($id)
    {
        $row=$this->model::withTrashed()->where('id',$id)->firstOrFail();
        $row->restore();
    }

}
