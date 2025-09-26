<?php

namespace App\Repositories;
use App\Traits\ImagesTrait;
use App\Models\Category;
use App\Models\Product;

class ProductRepository
{
    use ImagesTrait;
    public $repository;

    public function __construct(Product $repository)
    {
        $this->repository = $repository;
    }

    public function retrieve(){
        $mainCategories = $this->repository->get();
        return $mainCategories ;
    }

    public function store(array $data)
    {
        $model = $this->repository->create($data);
        return $model ;
        
        // $imagesNames = [];
        // if(isset($data['images'])){
        //     // $data['images'] = implode(',' , $data['images']);
        //     foreach($data['images'] as $image){
        //         $imagesNames[]['image'] = $this->saveImage($image, 'images/products');
        //         $imagesNames[]['product_id'] = $data['id'];
        //     }
        // }
    }

    public function find($id)
    {
        return $this->repository->findOrFail($id);
    }






}
