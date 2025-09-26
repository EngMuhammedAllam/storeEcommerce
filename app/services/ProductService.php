<?php

namespace App\services;

use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use Carbon\Carbon;
use App\Traits\ImagesTrait;
use Image ;


class ProductService
{

    use ImagesTrait;

    public $repository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->repository = $productRepository;
    }

    public function retrieve(){
        $productrepository = $this->repository->retrieve();
        return $productrepository ;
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
        return redirect()->route('products.show');

    }

    public function update($id, $data)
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
