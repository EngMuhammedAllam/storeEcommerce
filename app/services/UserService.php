<?php

namespace App\services;

use App\Repositories\UserRepository;
use App\Traits\ImagesTrait;
use Image ;


class UserService
{

    use ImagesTrait;

    public $repository;

    public function __construct(UserRepository $userRepository)
    {
        $this->repository = $userRepository;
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
        return redirect()->route('users.show');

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
