<?php

namespace App\Repositories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Builder;

class CarRepository extends BaseRepository
{
    public function __construct()
    {
        $this->queryBuilder = Car::query();
    }

    public function getAllByUser(int $userId): array
    {
        return $this->queryBuilder->where('user_id', $userId)->with('brand')->with('model')->get()->all();
    }

    public function updateForUserId(int $userId, int $id, array $data): int
    {
        return $this->queryBuilder->where('user_id', $userId)->where('id', $id)->update($data);
    }

    public function deleteForUserId(int $userId, int $id): int
    {
        return $this->queryBuilder->where('user_id', $userId)->where('id', $id)->delete();
    }
}
