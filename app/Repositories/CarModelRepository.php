<?php

namespace App\Repositories;

use App\Models\CarModel;
use Illuminate\Database\Eloquent\Builder;

class CarModelRepository extends BaseRepository
{
    public function __construct()
    {
        $this->queryBuilder = CarModel::query();
    }

    public function getAll(): array
    {
        return $this->queryBuilder->with('brand')->get()->all();
    }
}
