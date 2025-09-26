<?php

namespace App\services;

use App\Models\Setting;
use App\Services\UserService;
use Carbon\Carbon;

class SettingsService extends BaseServices
{
    public function __construct()
    {
        $this->model = new Setting();
    }

    public function store(array $data)
    {
        return $this->model->create($data)->assignRole($data['role_type']);
    }

    public function update(int $id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        $model->syncRoles($data['role_type']);
        return $model;
    }

    public function destroy(int $id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }


}
