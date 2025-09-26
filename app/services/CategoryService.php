<?php

namespace App\services;

use App\Models\Category;
use App\Models\Setting;
use App\Repositories\CategoryRepository;
use App\Services\UserService;
use Carbon\Carbon;
use App\Traits\ImagesTrait;
use Image ;


class CategoryService
{

    use ImagesTrait;

    public $repository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->repository = $categoryRepository;

    }

    public function retrieve(){
        $mainCategories = $this->repository->retrieve();
        return $mainCategories ;
    }

    public function store(array $data)
    {
        $model = $this->repository->store($data);
        return $model ;
    }

    public function find($id)
    {
        return $this->repository->find($id);
    }

    public function returnback()
    {
        return redirect()->route('categories.show');

    }

    public function update(int $id, array $data)
    {
        $model = $this->repository->find($id);
        $model->update($data);
        return $model;
    }

    public function destroy($id)
    {
        $model = $this->repository->find($id);
        $model->delete();
        return $model;
    }



}
