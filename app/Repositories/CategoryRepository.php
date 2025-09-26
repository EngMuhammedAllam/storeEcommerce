<?php

namespace App\Repositories;

use App\Models\Category;

class CategoryRepository
{

    public $repository;

    public function __construct(Category $repository)
    {
        $this->repository = $repository;
    }

    public function retrieve(){
        $mainCategories = $this->repository->where("parent_id" , 0)->orwhere("parent_id" , null)->get();
        return $mainCategories ;
    }

    public function store(array $data)
    {
        $model = $this->repository->create($data);
        return $model ;
    }

    public function find($id)
    {
        return $this->repository->findOrFail($id);
    }






}
